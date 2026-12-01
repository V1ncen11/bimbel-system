import Echo from 'laravel-echo'
import Pusher from 'pusher-js'

export default defineNuxtPlugin(() => {
  const runtimeConfig = useRuntimeConfig()
  const apiBaseUrl = String(runtimeConfig.public.apiBaseUrl).replace(/\/$/, '')
  const reverbAppKey = String(runtimeConfig.public.reverbAppKey)
  const reverbHost = String(runtimeConfig.public.reverbHost)
  const reverbPort = Number(runtimeConfig.public.reverbPort)
  const reverbScheme = String(runtimeConfig.public.reverbScheme)
  const forceTls = reverbScheme === 'https'

  const pusher = new Pusher(reverbAppKey, {
    cluster: '',
    wsHost: reverbHost,
    wsPort: reverbPort,
    wssPort: reverbPort,
    forceTLS: forceTls,
    enabledTransports: forceTls ? ['wss'] : ['ws'],
    channelAuthorization: {
      customHandler: ({ socketId, channelName }, callback) => {
        fetch(`${apiBaseUrl}/broadcasting/auth`, {
          method: 'POST',
          credentials: 'include',
          headers: {
            Accept: 'application/json',
            'Content-Type': 'application/x-www-form-urlencoded'
          },
          body: new URLSearchParams({
            socket_id: socketId,
            channel_name: channelName
          })
        })
          .then(async (response) => {
            if (!response.ok) {
              throw new Error(`Broadcast authorization failed with HTTP ${response.status}.`)
            }

            return await response.json()
          })
          .then((data) => callback(null, data))
          .catch((error: Error) => callback(error, null))
      }
    }
  })

  const echo = new Echo({
    broadcaster: 'reverb',
    client: pusher,
    namespace: false
  })

  return {
    provide: { echo }
  }
})
