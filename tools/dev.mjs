// Starts the whole site for local work: Laravel API (:8000), the mail queue worker and Nuxt (:3000).
// PHP 8.2+ is needed. Set PHP_BIN to point at it if `php` on PATH is older.
import { spawn, spawnSync } from 'node:child_process'
import { existsSync } from 'node:fs'
import { dirname, join } from 'node:path'
import { fileURLToPath } from 'node:url'

const root = join(dirname(fileURLToPath(import.meta.url)), '..')
const candidates = [process.env.PHP_BIN, 'C:/Users/d.grab/php84/php.exe', 'php'].filter(Boolean)

function phpVersion(bin) {
  const r = spawnSync(bin, ['-r', 'echo PHP_VERSION;'], { encoding: 'utf8' })
  return r.status === 0 ? r.stdout.trim() : null
}

const php = candidates.find((bin) => {
  if (bin !== 'php' && !existsSync(bin)) return false
  const v = phpVersion(bin)
  return v && Number(v.split('.')[0]) * 100 + Number(v.split('.')[1]) >= 802
})
if (!php) {
  console.error('PHP 8.2+ not found. Set PHP_BIN to your php.exe.')
  process.exit(1)
}

const colors = { api: 35, queue: 33, web: 36 }
const procs = [
  ['api', php, ['artisan', 'serve', '--host=127.0.0.1', '--port=8000'], join(root, 'backend')],
  ['queue', php, ['artisan', 'queue:listen', '--tries=3', '--timeout=60'], join(root, 'backend')],
  ['web', process.platform === 'win32' ? 'npm.cmd' : 'npm', ['run', 'dev'], join(root, 'frontend')],
]

const children = procs.map(([name, cmd, args, cwd]) => {
  const child = spawn(cmd, args, { cwd, shell: process.platform === 'win32' && cmd.endsWith('.cmd'), env: process.env })
  const tag = `\x1b[${colors[name]}m[${name}]\x1b[0m `
  const pipe = stream => stream.on('data', d => String(d).split(/\r?\n/).filter(Boolean).forEach(l => process.stdout.write(tag + l + '\n')))
  pipe(child.stdout)
  pipe(child.stderr)
  child.on('exit', code => process.stdout.write(`${tag}exited with ${code}\n`))
  return child
})

const stop = () => { children.forEach(c => c.kill()); process.exit(0) }
process.on('SIGINT', stop)
process.on('SIGTERM', stop)
