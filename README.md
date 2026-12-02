# Midrashkids

Midrashkids holds a story for children, the holiday or parasha it belongs to, and the age in the room.

![List in Midrashkids](docs/screenshots/list.svg)

![Form in Midrashkids](docs/screenshots/form.svg)

![Pocket view of Midrashkids](docs/screenshots/pocket.svg)

Midrashkids is a Judaism desk for **Jewish Kids Stories**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Stories** and **Households**.

## The work this week

Hanukkah 5787 begins at sunset on Friday 4 December 2026 and ends at nightfall on Saturday 12 December 2026. Shabbat falls inside the festival. Candles follow local lighting times, and the work restriction of the festival week applies to Shabbat itself.

In Midrashkids, that week is not a banner. You open **Stories** and write **Story** while the date is still true. Midrashkids holds a story for children, the holiday or parasha it belongs to, and the age in the room.

## Screens

The three pictures are this product. The list shows saved stories rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## What the desk stores

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Story | `story_title` | string | written by the steward |
| Holiday or parasha | `belongs_to` | string | written by the steward |
| Age | `age_band` | select | 4to6, 7to9, 10to12 |
| Told | `told_on` | date | written by the steward |
| Told | `told` | bool | written by the steward |
| Teller | `teller` | string | written by the steward |
| Script | `script` | text | written by the steward |

**Story.** On the Stories form this is the string a steward fills for Midrashkids. A saved example from the seeder looks like: Story 1.

**Holiday or parasha.** On the Stories form this is the string a steward fills for Midrashkids. A saved example from the seeder looks like: Holiday or parasha 1.

**Age.** On the Stories form this is the select a steward fills for Midrashkids. A saved example from the seeder looks like: 4to6.

**Told.** On the Stories form this is the date a steward fills for Midrashkids. A saved example from the seeder looks like: 2026-12-02.

**Told.** On the Stories form this is the bool a steward fills for Midrashkids. A saved example from the seeder looks like: yes.

**Teller.** On the Stories form this is the string a steward fills for Midrashkids. A saved example from the seeder looks like: Teller 1.

**Script.** On the Stories form this is the text a steward fills for Midrashkids. A saved example from the seeder looks like: Notes for script on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Three saved rows

| Story | Holiday or parasha | Age | Told | Told | Teller | Script |
| --- | --- | --- | --- | --- | --- | --- |
| Story 1 | Holiday or parasha 1 | 4to6 | 2026-12-02 | yes | Teller 1 | Notes for script on record 1. |
| Story 2 | Holiday or parasha 2 | 7to9 | 2026-12-03 | no | Teller 2 | Notes for script on record 2. |
| Story 3 | Holiday or parasha 3 | 10to12 | 2026-12-04 | yes | Teller 3 | Notes for script on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## People beside the record

**Households** keeps the people around the practice: name, role, shul, a way to reach them, whether they are active, and a short note. Roles for this faith are member, rabbi, gabbai, teacher, guest. A record in Stories can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## A steward's hour

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts stories rows and households.
3. Open **Stories**. Edit a seeded row or create one.
4. Fill Story, Holiday or parasha, Age, Told, Told, Teller, Script.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Honest limits

Candle lighting and Shabbat end times depend on the city. This desk stores the plan you made. It does not replace a local calendar or a rabbi.

Midrashkids does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## What can be added later

- Export `child_midrashim` when a household asks for its own copy.
- Remind stewards the day before a dated **Holiday or parasha** falls due.
- Let two people edit the same Midrashkids row without overwriting each other’s last note.
- Keep a weekly digest that lists open stories rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

