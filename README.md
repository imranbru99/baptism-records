# Fontbook

Fontbook records a candidate, the minister at the font, the godparents, and the date water was poured in the name of the Trinity.

![List in Fontbook](docs/screenshots/list.svg)

![Form in Fontbook](docs/screenshots/form.svg)

![Pocket view of Fontbook](docs/screenshots/pocket.svg)

Fontbook is a Christianity desk for **Baptism Records**. The public site explains the practice. The admin at `/admin` is where the records are kept. Two menus are live: **Baptisms** and **Households**.

## The practice

Thursday 3 December 2026 sits in the first week of Advent. Western churches that use the Revised Common Lectionary began Year B on Advent Sunday, 29 November. The Immaculate Conception is 8 December, and Christmas Day is 25 December. Many Orthodox churches keep the Nativity on 7 January 2027.

In Fontbook, that week is not a banner. You open **Baptisms** and write **Candidate** while the date is still true. Fontbook records a candidate, the minister at the font, the godparents, and the date water was poured in the name of the Trinity.

## Visuals

The three pictures are this product. The list shows saved baptisms rows. The form is a new entry. The pocket view is the same record on a narrow screen. Labels on the pictures are the fields below, not a shared mock with the title swapped.

## Fields

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Candidate | `candidate` | string | written by the steward |
| Date | `baptized_on` | date | written by the steward |
| Minister | `minister` | string | written by the steward |
| Godparents | `godparents` | string | written by the steward |
| Infant | `infant` | bool | written by the steward |
| Register number | `register_no` | string | written by the steward |
| Register margin | `margin` | text | written by the steward |

**Candidate.** On the Baptisms form this is the string a steward fills for Fontbook. A saved example from the seeder looks like: Candidate 1.

**Date.** On the Baptisms form this is the date a steward fills for Fontbook. A saved example from the seeder looks like: 2026-12-02.

**Minister.** On the Baptisms form this is the string a steward fills for Fontbook. A saved example from the seeder looks like: Minister 1.

**Godparents.** On the Baptisms form this is the string a steward fills for Fontbook. A saved example from the seeder looks like: Godparents 1.

**Infant.** On the Baptisms form this is the bool a steward fills for Fontbook. A saved example from the seeder looks like: yes.

**Register number.** On the Baptisms form this is the string a steward fills for Fontbook. A saved example from the seeder looks like: Register number 1.

**Register margin.** On the Baptisms form this is the text a steward fills for Fontbook. A saved example from the seeder looks like: Notes for register margin on record 1..

Search runs on the text columns. Dates sort. Yes/no fields show as icons. Select fields show as badges.

## Seeded records

| Candidate | Date | Minister | Godparents | Infant | Register number | Register margin |
| --- | --- | --- | --- | --- | --- | --- |
| Candidate 1 | 2026-12-02 | Minister 1 | Godparents 1 | yes | Register number 1 | Notes for register margin on record 1. |
| Candidate 2 | 2026-12-03 | Minister 2 | Godparents 2 | no | Register number 2 | Notes for register margin on record 2. |
| Candidate 3 | 2026-12-04 | Minister 3 | Godparents 3 | yes | Register number 3 | Notes for register margin on record 3. |

The seeder writes these three rows, plus three people on the households desk, so the admin is not an empty shell the first time you sign in.

## The circle

**Households** keeps the people around the practice: name, role, ministry, a way to reach them, whether they are active, and a short note. Roles for this faith are member, deacon, elder, minister, visitor. A record in Baptisms can stand alone. The circle is there when the work belongs to a household, a class, or a rota rather than to one private page.

## Run

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Sign in at `/admin` with `admin@example.com` / `password`. Change that password before anyone else can open the machine. MySQL is the intended database. Point `DB_CONNECTION` at sqlite only for a first look on a laptop.

## Admin walk

1. Read the public home so the week’s calendar is in view.
2. Sign in. The dashboard counts baptisms rows and households.
3. Open **Baptisms**. Edit a seeded row or create one.
4. Fill Candidate, Date, Minister, Godparents, Infant, Register number, Register margin.
5. Save. Search the list. Sort the date. Delete a row only when the community no longer needs the history.
6. Open **Households** and check that the people on the rota are still marked active.

## Kept local

Western Advent and many Orthodox dates do not fall on the same day. The record stores the feast you are actually keeping.

Fontbook does not sell a laboratory menu, a generic CRM, or a twelve-department government portal. Those starter screens are not in this admin. It also does not claim to be an official religious authority. Local clergy, imams, granthis, priests, rabbis, and calendar committees remain the people who announce the practice.

## Ahead

- Export `baptism_rows` when a household asks for its own copy.
- Remind stewards the day before a dated **Date** falls due.
- Let two people edit the same Fontbook row without overwriting each other’s last note.
- Keep a weekly digest that lists open baptisms rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

