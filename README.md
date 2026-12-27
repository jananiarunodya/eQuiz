# e-Quiz — PHP/MySQL-ready UI starter

This is a responsive front-end prototype based on the uploaded **“e-Quiz - Simple E-Learning Quiz and Grading System”** design document.

## Included screens
- Login and student registration
- Student dashboard
- Available quizzes with search and status filter
- Quiz attempt page with question navigation
- Quiz result page
- Student result history
- Administrator dashboard
- Quiz create/edit/delete UI
- Question management UI for multiple-choice questions
- Administrator view of student results

## Run in VS Code
1. Extract the ZIP.
2. Open the `equiz_php_starter` folder in VS Code.
3. For a quick visual preview, open `index.html` in your browser.
4. To prepare for PHP/MySQL integration, move the folder under your XAMPP `htdocs` directory and open it through `http://localhost/equiz_php_starter/`.
5. Rename `index.html` to `index.php` when you are ready to add PHP includes/session checks. The current code is static HTML/CSS/JS and can run without PHP.

## Suggested PHP file structure

```text
equiz_php_starter/
├── index.php                 # login page / entry point
├── register.php              # student registration
├── student/
│   ├── dashboard.php
│   ├── quizzes.php
│   ├── attempt.php
│   ├── submit_quiz.php       # server-side grading and result storage
│   └── results.php
├── admin/
│   ├── dashboard.php
│   ├── quizzes.php           # create/edit/delete quizzes
│   ├── questions.php         # manage MCQs and correct answers
│   └── results.php
├── config/
│   └── database.php          # PDO connection
├── assets/
│   ├── css/style.css
│   └── js/app.js
└── README.md
```

## Suggested mapping to the design document schema
- `USER(user_id, name, email, password, role)`
- `QUIZ(quiz_id, title, description, duration, status, created_by)`
- `QUESTION(question_id, quiz_id, question_text, marks)`
- `ANSWER(answer_id, question_id, answer_text, is_correct)`
- `QUIZ_ATTEMPT(attempt_id, user_id, quiz_id, start_time, submit_time, status)`
- `SUBMITTED_ANSWER(submitted_answer_id, attempt_id, question_id, answer_id)`
- `RESULT(result_id, attempt_id, user_id, quiz_id, score, total_marks, grade, result_date)`

## Important before production / assessment
- This prototype uses in-memory sample data. Created/edited quizzes and quiz results reset when the page reloads.
- Login and registration are demonstrations, not real authentication.
- For the actual project, use PHP sessions and `password_hash()` / `password_verify()` for credentials.
- Use PDO prepared statements for database queries.
- Validate all inputs on the server.
- Check user roles on every protected PHP page.
- Calculate scores on the server; do not trust JavaScript-calculated scores.
- Do not send correct-answer flags to the student browser before the quiz is submitted.
- Store timestamps and results in MySQL after successful submission.
- Use CSRF protection for state-changing forms if appropriate for your implementation.
