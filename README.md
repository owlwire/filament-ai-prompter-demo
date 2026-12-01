<p align="center">
  <picture>
    <source media="(prefers-color-scheme: dark)" srcset="https://raw.githubusercontent.com/owlwire/filament-ai-prompter/main/art/screenshot-mention-dark.png">
    <img alt="Owlwire AI Prompter answering a question about an order" src="https://raw.githubusercontent.com/owlwire/filament-ai-prompter/main/art/screenshot-mention-light.png">
  </picture>
</p>

# Owlwire AI Prompter demo

A small [Filament](https://filamentphp.com) app to try [Owlwire AI Prompter](https://github.com/owlwire/filament-ai-prompter). It is the admin panel of **Bean & Co.**, a fictional coffee wholesaler with customers, products and orders, so you can ask real questions about real-looking data.

## Run it

You need PHP 8.3+, Composer and an API key for any AI provider supported by [Prism](https://prismphp.com) (Anthropic, OpenAI, Gemini, Mistral, Ollama, …).

```bash
git clone https://github.com/owlwire/filament-ai-prompter-demo.git
cd filament-ai-prompter-demo
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed
```

Add your key to `.env`:

```dotenv
AI_PROMPTER_PROVIDER=anthropic
AI_PROMPTER_MODEL=claude-sonnet-5-5
ANTHROPIC_API_KEY=your-key
```

To use another provider, change the three lines, for example `openai` with `gpt-5` and `OPENAI_API_KEY`, or `ollama` with a local model and `OLLAMA_URL=http://localhost:11434`.

Start the app:

```bash
php artisan serve
```

Open http://127.0.0.1:8000 and sign in with the demo account:

- **Email:** `admin@example.com`
- **Password:** `password`

## Things to try

- Click a quick action: **Orders summary**, **Low stock** or **Customers by city**.
- Type `@` in the prompt and pick an order or a customer, then ask about it, for example "Draft an update email to this customer".
- Pick **Order** in the scope selector to focus the assistant on orders.

The customers' `tax_number` is listed in `hiddenAttributes()` in `app/Providers/Filament/AdminPanelProvider.php`, so it is never sent to the AI provider. That file holds the whole plugin configuration.

## Reset the data

```bash
php artisan migrate:fresh --seed
```

> This demo lets every user open the panel and ships with a known password. Don't deploy it as is.

## License

MIT. See [LICENSE.md](LICENSE.md).
