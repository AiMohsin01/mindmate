# MindMate

A mental health support chatbot web app for university students, built with PHP and MySQL (runs on XAMPP), with Dialogflow integration.

## Setup
1. Copy this folder into `xampp/htdocs/`.
2. Create a MySQL database named `mindmate` and import `sql/schema.sql`.
3. Run `composer install` to get the Google Dialogflow client.
4. Put your Google Cloud service account key in `config/` and update the file name in `dialogflow.php`.
5. Open `http://localhost/mindmate/` in your browser.
