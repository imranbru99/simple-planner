# Quietplan

Quietplan is a single line for a date: what matters, what can wait, and a one-line reason.

![List of Simple Planner records in Quietplan](docs/screenshots/list.svg)

![New Plan form in Quietplan](docs/screenshots/form.svg)

![Pocket view of Quietplan](docs/screenshots/pocket.svg)

Quietplan is the Simple Planner for a person in Medellin. The only working list in the admin is **Plan**. Records live in `quiet_entries`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Quietplan when they need date written down before the day moves on. Quietplan is a single line for a date: what matters, what can wait, and a one-line reason. The city on the home page is Medellin because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Plan, and add a row. Each row is one simple planner entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Quietplan screens, not a shared mock. The list shows saved rows. The form shows a new plan entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Date, What matters, Can wait, Reason.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Date | `for_date` | date | free value |
| What matters | `matters` | string | free value |
| Can wait | `can_wait` | string | free value |
| Reason | `reason` | text | free value |

- **Date** (`for_date`) is the date a person fills when they are working in Quietplan. On the Plan screen it is not optional decoration. Example: 2026-12-02.
- **What matters** (`matters`) is the string a person fills when they are working in Quietplan. On the Plan screen it is not optional decoration. Example: What matters 1.
- **Can wait** (`can_wait`) is the string a person fills when they are working in Quietplan. On the Plan screen it is not optional decoration. Example: Can wait 1.
- **Reason** (`reason`) is the text a person fills when they are working in Quietplan. On the Plan screen it is not optional decoration. Example: Notes for reason on record 1..

## A worked week

| Date | What matters | Can wait | Reason |
| --- | --- | --- | --- |
| 2026-12-02 | What matters 1 | Can wait 1 | Notes for reason on record 1. |
| 2026-12-03 | What matters 2 | Can wait 2 | Notes for reason on record 2. |
| 2026-12-04 | What matters 3 | Can wait 3 | Notes for reason on record 3. |

Read the first row as a real entry a person in Medellin would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many plan rows exist.
3. Open **Plan**.
4. Create a row. Start with **Date**.
5. Fill What matters, Can wait, Reason.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Quietplan does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on simple planner.

## Road ahead

- Export the `quiet_entries` table when a person asks for their own copy.
- Remind Medellin users the day before a dated **What matters** falls due.
- Let two people share one Quietplan login without overwriting each other's last edit.
- Add a quiet weekly email that lists open plan rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

