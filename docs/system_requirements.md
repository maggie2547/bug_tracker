## System Requirements

### Functional Requirements
- User authentication with roles: Admin, Developer, Tester, Client
- Manage projects (Admin creates)
- Report bugs with title, description, project, severity, optional assignment
- Update bug status: Open, In Progress, Resolved, Closed
- Dashboard: counts by status and severity; recent bugs
- Search/filter bugs by project, severity, status, keywords
- Comments on bugs
- Attachments (future enhancement)
- Reports: fixed vs pending, average resolution time

### Non-Functional Requirements
- Stack: PHP 8+, MySQL/MariaDB, Bootstrap 5
- Security: prepared statements, session hardening, role checks
- Performance: server-side pagination (future), indexed columns
- Usability: responsive UI, accessible components
- Deployability: XAMPP on Windows

### User Roles & Permissions
- Admin: manage users (future), create projects, view reports
- Developer: view/own assigned bugs, update status, comment
- Tester: report bugs, comment, update status
- Client: report bugs, view own project bugs (future scoping)


