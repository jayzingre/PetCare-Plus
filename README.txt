PETCARE+ — COMPLETE UI + WORKING MODULE UPDATE

Setup
1. Extract this folder to XAMPP/htdocs/PetCare-Plus
2. Start Apache and MySQL.
3. Open http://localhost/PetCare-Plus/
4. config/database.php automatically creates/migrates the petcare_plus database. You can also import database.sql in phpMyAdmin.

Demo accounts
Owner: owner@petcare.test / password
Vet: vet@petcare.test / password
Admin: admin@petcare.test / password

Important UI corrections in this build
- Home is clean for logged-out visitors: Dashboard and Cart appear only after login.
- Navigation has ONE Shop item; the duplicate Pet Shop/Care Shop entries are removed.
- Services is a dedicated page with one clear image per service card and a spaced editorial frame.
- Dashboard has a real image hero, image-backed pet actions, appointment/reminder panels and emergency section.
- My Pets has one page hero image and clean pet cards.
- Vets now contains multiple Nagpur-area doctors, ratings, specialties, approximate distance sorting with browser location, profiles and real future slots from MySQL.
- Doctor profiles show description, clinic, experience, consultation fee/type, rating and available slots.
- FAQ + PetCare rating appear at the end of internal pages; the home page has its own FAQ/trust sections.
- Contact page is rebuilt as an inset two-part visual layout.
- Profile page is rebuilt with a cover image, avatar, account stats and editable details.
- Login/register/forgot-password screens have a new animated editorial UI.
- Forgot password has a complete code -> verify -> new password flow.

Gmail password reset
For real Gmail delivery, use a Google App Password (not your normal Gmail password) and configure:
PETCARE_GMAIL = your Gmail address
PETCARE_GMAIL_APP_PASSWORD = your 16-character Google App Password
in config/mail.php or as environment variables. Without SMTP credentials, local mode displays the generated test code so the complete reset flow can still be tested.

No uploaded/reference MP4 is used as a background in this build.

PETCARE AI - LIVE MODE
----------------------
The floating AI icon is a small animated eye button. Its pupils follow the mouse cursor locally in the browser; no camera or face tracking is used.
For true general-purpose AI answers, set the server environment variable PETCARE_OPENAI_API_KEY (or OPENAI_API_KEY). The PHP server calls the OpenAI Responses API; the key is never sent to browser JavaScript.
Optional: PETCARE_AI_MODEL (default gpt-5.6-luna), PETCARE_AI_REASONING (default medium).
If no API key is configured, PetCare keeps a local fallback for common pet-care/site questions.
