# Multitimer

Multitimer is a named countdown: the minutes, what it is for, and whether it repeats.

![List of Timer Multiple records in Multitimer](docs/screenshots/list.svg)

![New Timers form in Multitimer](docs/screenshots/form.svg)

![Pocket view of Multitimer](docs/screenshots/pocket.svg)

Multitimer is the Timer Multiple for a person in Nairobi. The only working list in the admin is **Timers**. Records live in `named_timers`. The public page says what the product is. The admin is where the records are typed.

## Who opens this

Someone reaches for Multitimer when they need name written down before the day moves on. Multitimer is a named countdown: the minutes, what it is for, and whether it repeats. The city on the home page is Nairobi because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Timers, and add a row. Each row is one timer multiple entry. There is no second product hiding in the menu.

## Screens

The three pictures at the top are the Multitimer screens, not a shared mock. The list shows saved rows. The form shows a new timers entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Name, Minutes, For, Repeats.

## Columns on the record

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Name | `name` | string | free value |
| Minutes | `minutes` | int | free value |
| For | `purpose` | string | free value |
| Repeats | `repeats` | bool | free value |

- **Name** (`name`) is the string a person fills when they are working in Multitimer. On the Timers screen it is not optional decoration. Example: Name 1.
- **Minutes** (`minutes`) is the int a person fills when they are working in Multitimer. On the Timers screen it is not optional decoration. Example: 3.
- **For** (`purpose`) is the string a person fills when they are working in Multitimer. On the Timers screen it is not optional decoration. Example: For 1.
- **Repeats** (`repeats`) is the bool a person fills when they are working in Multitimer. On the Timers screen it is not optional decoration. Example: yes.

## Sample entries

| Name | Minutes | For | Repeats |
| --- | --- | --- | --- |
| Name 1 | 3 | For 1 | yes |
| Name 2 | 7 | For 2 | no |
| Name 3 | 11 | For 3 | yes |

Read the first row as a real entry a person in Nairobi would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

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
2. The dashboard counts how many timers rows exist.
3. Open **Timers**.
4. Create a row. Start with **Name**.
5. Fill Minutes, For, Repeats.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Boundaries

Multitimer does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on timer multiple.

## Later

- Export the `named_timers` table when a person asks for their own copy.
- Remind Nairobi users the day before a dated **Minutes** falls due.
- Let two people share one Multitimer login without overwriting each other's last edit.
- Add a quiet weekly email that lists open timers rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

