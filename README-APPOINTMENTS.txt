APPOINTMENT BOOKING SETUP

1. Import the database
   - If you are creating the database for the first time, import schema.sql.
   - If hms_db already exists, import appointment.sql instead. It creates only the new appointments table.

2. Run the project with XAMPP
   - Copy the hms folder into C:\xampp\htdocs\
   - Start Apache and MySQL.
   - Open http://localhost/hms/home.php

3. Book an appointment
   - Fill in the appointment form on the home page.
   - The form sends a POST request to appointment_submit.php.
   - The appointment is stored in the appointments table.
   - The selected doctor is linked to the existing doctors table.
   - A doctor cannot have two scheduled appointments in the same date/time slot.

4. Manage appointments
   - Admin: http://localhost/hms/admin/appointments.php
     Admin can view all appointments and update their status.
   - Doctor: http://localhost/hms/doctor/appointments.php
     Doctors can view appointments assigned to their account.

5. Existing PHP/MySQL modules are retained. The appointment feature adds a new table and new appointment-specific PHP pages; it does not replace the existing patient, doctor, billing, medicine, login, or database connection logic.
