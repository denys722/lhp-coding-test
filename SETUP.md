# Local setup (coding test)

PHP is not installed on the host. This project uses Docker wrappers in `bin/`.

## Prerequisites

- Docker
- Node.js 20+ (via nvm is fine)
- npm

## One-time setup (already done)

```bash
cd lhp-coding-test-main
cp .env.example .env          # if missing
touch database/database.sqlite
./bin/composer install
./bin/artisan key:generate
./bin/artisan migrate
SEED_ROWS=5000 ./bin/artisan db:seed   # use 50000+ when testing perf
npm install
PATH="$(pwd)/bin:$PATH" npm run build
```

## Daily commands

```bash
# Run tests
./bin/artisan test

# Start Laravel (terminal 1)
./bin/artisan serve --host=0.0.0.0 --port=8000

# Start Vite dev server (terminal 2)
PATH="$(pwd)/bin:$PATH" npm run dev

# Queue worker for emails/jobs (terminal 3)
./bin/artisan queue:work

# Scheduler for reminder emails (terminal 4, or cron)
./bin/artisan schedule:work
```

Open http://localhost:8000/events

## Seed size

Default seeder creates 1,250,000 events (~2.5 GB). For development:

```bash
SEED_ROWS=5000 ./bin/artisan migrate:fresh --seed
```

## AI tooling

### Laravel Boost (MCP)

Installed via Composer. MCP config: `.cursor/mcp.json`

To finish Boost guidelines/skills interactively (pick Cursor when prompted):

```bash
./bin/artisan boost:install
```

### Claude Code agents

Installed in `.claude/agents/`:

- `laravel-specialist` — backend (Eloquent, queues, mail, tests)
- `frontend-developer` — Vue/Inertia pages

Usage in Claude Code:

```
@laravel-specialist design the attendee registration flow
@frontend-developer build Event Visual 1 as a card grid
```

Install more from https://aitmpl.com:

```bash
npx claude-code-templates@latest --agent programming-languages/laravel-specialist --yes
```

## Mail

Emails log to `storage/logs/laravel.log` (`MAIL_MAILER=log` in `.env`).
