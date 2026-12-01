# Bimbel Management Frontend

Look at the [Nuxt documentation](https://nuxt.com/docs/getting-started/introduction) to learn more.

## Setup

Make sure to install dependencies:

```bash
# npm
npm install

# pnpm
pnpm install

# yarn
yarn install

# bun
bun install
```

## Development Server

Gunakan script PowerShell berikut untuk menjalankan Nuxt dengan Node.js 24.22.3 tanpa mengubah PATH global:

```powershell
Set-Location D:\laragon\www\bimbel-system\frontend
powershell.exe -NoProfile -ExecutionPolicy Bypass -File .\dev.ps1
```

Argumen Nuxt dapat diteruskan bila diperlukan, misalnya:

```powershell
powershell.exe -NoProfile -ExecutionPolicy Bypass -File .\dev.ps1 --host 127.0.0.1 --port 3200
```

`-ExecutionPolicy Bypass` hanya berlaku pada proses PowerShell tersebut dan tidak mengubah policy global. Script memvalidasi runtime Node.js dan memakai PATH hanya untuk proses tersebut.

Start the development server on `http://localhost:3000`:

```bash
# npm
npm run dev

# pnpm
pnpm dev

# yarn
yarn dev

# bun
bun run dev
```

## Production

Build the application for production:

```bash
# npm
npm run build

# pnpm
pnpm build

# yarn
yarn build

# bun
bun run build
```

Locally preview production build:

```bash
# npm
npm run preview

# pnpm
pnpm preview

# yarn
yarn preview

# bun
bun run preview
```

Check out the [deployment documentation](https://nuxt.com/docs/getting-started/deployment) for more information.
