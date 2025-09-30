## Testing Plan

### Scope
- Authentication: login/logout, role checks
- Projects: create, list; visibility by roles
- Bugs: create, filter, search, assign, status update
- Comments: add, list order
- Reports: counts and average resolution time

### Test Data
- Seed via `scripts/seed.php` to create admin and a sample project

### Test Cases
1. Login with admin@example.com / admin123 succeeds
2. Create a new project as Admin
3. Report a bug with each severity
4. Assign a bug to a developer and set status to In Progress
5. Resolve a bug and verify it shows in reports Fixed
6. Add comments and verify most recent first
7. Search by keyword and filter by project/severity/status

### Non-Functional
- Try invalid inputs; ensure prepared statements prevent SQL injection
- Access control: non-logged users redirected to login
- Performance sanity: list pages load under 1s with 100 records (dev env)


