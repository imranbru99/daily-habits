# Dailymark

Dailymark ticks a habit for a date and notes the time of day you did it.

![List of Daily Habits records in Dailymark](docs/screenshots/list.svg)

![New Daily form in Dailymark](docs/screenshots/form.svg)

![Pocket view of Dailymark](docs/screenshots/pocket.svg)

Dailymark is the Daily Habits for a person in Colombo. The only working list in the admin is **Daily**. Records live in `daily_habits`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Dailymark when they need habit written down before the day moves on. Dailymark ticks a habit for a date and notes the time of day you did it. The city on the home page is Colombo because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Daily, and add a row. Each row is one daily habits entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Dailymark screens, not a shared mock. The list shows saved rows. The form shows a new daily entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Habit, Date, Done, When.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Habit | `habit` | string | free value |
| Date | `for_date` | date | free value |
| Done | `done` | bool | free value |
| When | `daypart` | select | morning, midday, night |

- **Habit** (`habit`) is the string a person fills when they are working in Dailymark. On the Daily screen it is not optional decoration. Example: Habit 1.
- **Date** (`for_date`) is the date a person fills when they are working in Dailymark. On the Daily screen it is not optional decoration. Example: 2026-12-02.
- **Done** (`done`) is the bool a person fills when they are working in Dailymark. On the Daily screen it is not optional decoration. Example: yes.
- **When** (`daypart`) is the select a person fills when they are working in Dailymark. On the Daily screen it is not optional decoration. Example: morning.

## Sample entries

| Habit | Date | Done | When |
| --- | --- | --- | --- |
| Habit 1 | 2026-12-02 | yes | morning |
| Habit 2 | 2026-12-03 | no | midday |
| Habit 3 | 2026-12-04 | yes | night |

Read the first row as a real entry a person in Colombo would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Setup

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## Daily use

1. Open `/admin` and sign in.
2. The dashboard counts how many daily rows exist.
3. Open **Daily**.
4. Create a row. Start with **Habit**.
5. Fill Date, Done, When.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Dailymark does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on daily habits.

## Later

- Export the `daily_habits` table when a person asks for their own copy.
- Remind Colombo users the day before a dated **Date** falls due.
- Let two people share one Dailymark login without overwriting each other's last edit.
- Add a quiet weekly email that lists open daily rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

