export interface ApiEnvelope<T> {
  data: T
  message?: string
  meta?: Record<string, unknown>
  links?: Record<string, string | null>
}

export type ApiValidationErrors = Record<string, string[]>

export type ApiClientErrorCode =
  | 'NETWORK_ERROR'
  | 'REQUEST_TIMEOUT'
  | 'INVALID_RESPONSE'
  | 'UNAUTHENTICATED'
  | 'CSRF_TOKEN_MISMATCH'
  | 'VALIDATION_FAILED'
  | 'API_ERROR'

export class ApiClientError extends Error {
  readonly status: number
  readonly code: ApiClientErrorCode | string
  readonly errors: ApiValidationErrors

  constructor(
    message: string,
    options: {
      status?: number
      code?: ApiClientErrorCode | string
      errors?: ApiValidationErrors
    } = {}
  ) {
    super(message)
    this.name = 'ApiClientError'
    this.status = options.status ?? 0
    this.code = options.code ?? 'API_ERROR'
    this.errors = options.errors ?? {}
  }
}

interface ApiRequestOptions extends Omit<RequestInit, 'body' | 'method'> {
  method?: string
  body?: unknown
  timeoutMs?: number
}

interface ApiErrorPayload {
  message?: string
  code?: string
  errors?: ApiValidationErrors
}

const csrfMethods = new Set(['POST', 'PUT', 'PATCH', 'DELETE'])

const readCookie = (name: string): string | null => {
  if (import.meta.server || typeof document === 'undefined') {
    return null
  }

  const prefix = `${name}=`
  const cookie = document.cookie.split('; ').find((value) => value.startsWith(prefix))

  return cookie ? decodeURIComponent(cookie.slice(prefix.length)) : null
}

const parseErrorPayload = async (response: Response): Promise<ApiErrorPayload> => {
  try {
    return await response.json() as ApiErrorPayload
  } catch {
    return {}
  }
}

export const useApiClient = () => {
  const runtimeConfig = useRuntimeConfig()
  const baseUrl = String(runtimeConfig.public.apiBaseUrl).replace(/\/$/, '')
  let csrfRequest: Promise<void> | null = null

  const fetchWithTimeout = async (url: string, options: RequestInit, timeoutMs: number): Promise<Response> => {
    const controller = new AbortController()
    const timeout = setTimeout(() => controller.abort(), timeoutMs)

    try {
      return await globalThis.fetch(url, { ...options, signal: controller.signal })
    } catch (error) {
      if (error instanceof DOMException && error.name === 'AbortError') {
        throw new ApiClientError('Permintaan melebihi batas waktu.', {
          code: 'REQUEST_TIMEOUT'
        })
      }

      throw new ApiClientError('Backend tidak dapat dihubungi.', {
        code: 'NETWORK_ERROR'
      })
    } finally {
      clearTimeout(timeout)
    }
  }

  const ensureCsrfCookie = async (timeoutMs: number): Promise<void> => {
    if (import.meta.server) {
      return
    }

    if (csrfRequest) {
      return csrfRequest
    }

    csrfRequest = fetchWithTimeout(
      `${baseUrl}/sanctum/csrf-cookie`,
      {
        method: 'GET',
        credentials: 'include',
        headers: { Accept: 'application/json' }
      },
      timeoutMs
    ).then(async (response) => {
      if (!response.ok) {
        const payload = await parseErrorPayload(response)
        throw new ApiClientError(payload.message ?? 'Sesi keamanan gagal disiapkan.', {
          status: response.status,
          code: payload.code ?? 'API_ERROR',
          errors: payload.errors
        })
      }
    }).finally(() => {
      csrfRequest = null
    })

    return csrfRequest
  }

  const request = async <T>(path: string, options: ApiRequestOptions = {}): Promise<ApiEnvelope<T>> => {
    const method = (options.method ?? 'GET').toUpperCase()
    const timeoutMs = options.timeoutMs ?? 10000
    const headers = new Headers(options.headers)
    headers.set('Accept', 'application/json')

    if (options.body !== undefined && !(options.body instanceof FormData)) {
      headers.set('Content-Type', 'application/json')
    }

    if (csrfMethods.has(method)) {
      await ensureCsrfCookie(timeoutMs)
      const xsrfToken = readCookie('XSRF-TOKEN')

      if (xsrfToken) {
        headers.set('X-XSRF-TOKEN', xsrfToken)
      }
    }

    const response = await fetchWithTimeout(
      `${baseUrl}${path.startsWith('/') ? path : `/${path}`}`,
      {
        ...options,
        method,
        headers,
        credentials: 'include',
        body: options.body === undefined || options.body instanceof FormData
          ? options.body as BodyInit | undefined
          : JSON.stringify(options.body)
      },
      timeoutMs
    )

    if (response.status === 204) {
      return { data: undefined as T }
    }

    const payload = await parseErrorPayload(response)

    if (!response.ok) {
      throw new ApiClientError(payload.message ?? 'Permintaan gagal diproses.', {
        status: response.status,
        code: payload.code ?? 'API_ERROR',
        errors: payload.errors
      })
    }

    if (!('data' in payload)) {
      throw new ApiClientError('Respons backend tidak sesuai kontrak.', {
        status: response.status,
        code: 'INVALID_RESPONSE'
      })
    }

    return payload as ApiEnvelope<T>
  }

  return {
    request,
    get: <T>(path: string, options: Omit<ApiRequestOptions, 'method' | 'body'> = {}) => request<T>(path, { ...options, method: 'GET' }),
    post: <T>(path: string, body?: unknown, options: Omit<ApiRequestOptions, 'method' | 'body'> = {}) => request<T>(path, { ...options, method: 'POST', body }),
    put: <T>(path: string, body?: unknown, options: Omit<ApiRequestOptions, 'method' | 'body'> = {}) => request<T>(path, { ...options, method: 'PUT', body }),
    patch: <T>(path: string, body?: unknown, options: Omit<ApiRequestOptions, 'method' | 'body'> = {}) => request<T>(path, { ...options, method: 'PATCH', body }),
    delete: <T>(path: string, options: Omit<ApiRequestOptions, 'method' | 'body'> = {}) => request<T>(path, { ...options, method: 'DELETE' }),
  }
}

export const useApiRequest = <T>(request: () => Promise<T>) => {
  const pending = ref(false)
  const error = shallowRef<ApiClientError | null>(null)

  const execute = async (): Promise<T | null> => {
    if (pending.value) {
      return null
    }

    pending.value = true
    error.value = null

    try {
      return await request()
    } catch (caughtError) {
      error.value = caughtError instanceof ApiClientError
        ? caughtError
        : new ApiClientError('Terjadi kesalahan yang tidak terduga.', { code: 'API_ERROR' })
      return null
    } finally {
      pending.value = false
    }
  }

  return { pending, error, execute }
}
