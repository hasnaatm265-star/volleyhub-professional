VOLLEYHUB PROFESSIONAL - NO LOGIN
================================
A PHP + MySQL starter application for local XAMPP use.

INSTALL
1. Extract this folder to C:\xampp\htdocs\VolleyHub_Professional
2. Start Apache and MySQL in XAMPP.
3. Open phpMyAdmin and import database.sql.
4. Open http://localhost/VolleyHub_Professional/

DATABASE
- Database created: volleyhub_professional
- Host: 127.0.0.1
- User: root
- Password: blank (change config.php if yours differs)
- Separate DB: does not overwrite your existing 16-table database.

INCLUDED WORKING AREAS
- Dashboard and public home
- Teams CRUD
- Players CRUD and team assignment
- Coaches CRUD
- Fixtures/matches CRUD
- Set-by-set match scoring
- Tournament CRUD
- Basic tournament standings calculation (requires tournament_teams records)
- Venues creation/list
- Player statistics summary (reads player_match_stats)
- Attendance recording
- Notices CRUD
- Contact message form
- Responsive dark sports layout
- No login or password.

IMPORTANT LIMITATIONS - READ HONESTLY
- This is a first professional foundation, not a fully finished enterprise product.
- Player/team photo upload and gallery upload are not implemented yet.
- Tournament team registration UI is not implemented; standings expects rows in tournament_teams.
- Player match-stat entry UI is not implemented; stats page displays saved stats only.
- Point-by-point scoring, referee assignment UI, automatic match scheduling, PDF exports,
  advanced reports, audit logs, and a full public team/player profile experience are not included.
- The scoring page records set totals, not every rally/point.
- No login means anyone who can reach this site can modify/delete records. Keep local/private;
  do not publish it directly on the internet.
- No automated migration from your existing 16-table database is performed.
- Back up your database before importing or changing schemas.
