# Assassin's Creed

## ⚔️ The legend. The trailers. The 547 MB.

This was my **very first website**, built in winter 2023–2024 when I had just
discovered HTML, CSS — and apparently no concept of moderation whatsoever.

The evidence is still all here, in glorious raw form:

- **13 trailer videos** and **53 images** — because why link a trailer when you can
  carry the entire saga in the repo? (Total damage: ~547 MB. GitHub forgave me.)
- A shop page, an explore page, a ranking page, buy/order flows — ambition defied
  file organisation.
- A whole **accounts system**: `signup.php` / `login.php` / `connexion.php`
  talking to a MariaDB database (`assassinscreed_database.sql` — straight out of
  phpMyAdmin, as tradition demands), with `accounts`, `games` and `purchase` tables.

Was the design… *fine-evolved*? It was 2024-me doing his best with `styles.css`
and main-character energy. Judge it as archaeology, not as UI.

And honestly? Look at the timeline on [my profile](https://github.com/KousssayN):
this glorious over-enthusiastic fan site is project #1 — everything since has
been a long, steady climb from here. Every developer’s first site is a crime
scene; mine just had better trailers.

## Run anywhere with Docker

```bash
docker compose up --build
# web: http://localhost:8095   (set APP_PORT to change the host port)
# MariaDB is initialised automatically from assassinscreed_database.sql
```

`connexion.php` reads `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASSWORD` from the
environment (defaults keep the original XAMPP behaviour: `localhost` / `root` /
no password / `assassinscreed_database`).

## Run without Docker (the 2024 way)

XAMPP: Apache + MySQL, import `assassinscreed_database.sql`, open `index.html`.

> ⚠️ Throwback-database warning: the SQL dump still contains the original demo
> accounts from 2024 (plaintext passwords included, as was the custom). Treat
> this database as a museum exhibit — do not reuse those credentials anywhere.
