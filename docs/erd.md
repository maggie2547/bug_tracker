## ERD

Entities and relationships:

- users (user_id PK) 1..* — reports/assigned_to — bugs
- projects (project_id PK) 1..* — contains — bugs
- bugs (bug_id PK) 1..* — has — comments
- bugs (bug_id PK) 1..* — has — attachments

Key fields:
- users: user_id, name, email, password, role
- projects: project_id, project_name, description
- bugs: bug_id, project_id (FK), reported_by (FK users), assigned_to (FK users), title, description, severity, status, created_at, updated_at
- comments: comment_id, bug_id (FK), user_id (FK), comment, created_at
- attachments: attachment_id, bug_id (FK), file_path, uploaded_at

Diagram (ASCII):

users (user_id) ----< bugs.reported_by
       (user_id) ----< bugs.assigned_to

projects (project_id) ----< bugs (project_id)

bugs (bug_id) ----< comments (bug_id)
bugs (bug_id) ----< attachments (bug_id)


