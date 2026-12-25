SCENARIO 06 – BOOKS AND STATIONERY

RUN THE WEBSITE
1. Copy the website folder to htdocs (XAMPP) or www (WampServer) and give it a short name.
2. Run database.sql in phpMyAdmin, SQL tab.
3. Open http://localhost/FOLDER_NAME/catalogue.html

WEBSITE FILES
MessageApplet.jar
buy.php
catalogue.html
connection.php
customer_orders.php
database.sql
insert_data.sql
queries.sql
style.css

NOTES
- The code comes from the original Canva slides of this scenario.
- On the slides, the PHP pages have no header, menu and footer. Here they are copied from catalogue.html so the pages open complete.
- This scenario has no PHP and XML task. Use GENERAL CODE TEMPLATES / PHP and XML.
- insert_data.sql has placeholders. Replace them with the data of the exam files.
- The Actual Result column in the Test Log is empty on purpose. Fill it after your own test.
- Known issue in the original code: the success message shows ID 0, because mysqli_insert_id() is read after an UPDATE. The record is saved correctly.
