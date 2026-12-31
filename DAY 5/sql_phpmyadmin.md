Design the database for the notice board: users, notices and categories tables with keys and relations. Write SELECT, INSERT, UPDATE, DELETE and JOIN queries.
i make a database using phpMyAdmin which name is notice_board
and in database i create a 3 table:
  * users
    -user_id
    -user_name
    -email
    -password
    -role
  * categories
    -category_id
    -category_name
    -description
  * notices
    -notice_id
    -user_id
    -category_id
    -title
    -description
    -publish_date
    -expiry_date
    -status

    In all table i insert record using insert query
    ----------------------------------------------------
    insert into user (user_id,name,email,password,role) values (1,'Tejas','tejas@gmail.com','tejas@7727','Admin'),
(2,'Bhautik','bhautik@gmail.com','bhautik@1303','Faculty');

insert into categories (category_name, description)
values
('Examination', 'All examination related notices'),
('Events', 'College events and functions'),
('Holidays', 'College holiday announcements'),
('Sports', 'Sports activities and tournaments'),
('General', 'General college announcements');

insert into notices
(user_id, category_id, title, description, publish_date, expiry_date, status)
values
(1, 1, 'BCA Semester 6 Exam',
 'BCA Semester 6 examination starts from 15 January.',
 '2026-12-31', '2027-01-15', 'Active'),

(2, 2, 'Annual Function',
 'Annual function will be organised in college.',
 '2026-12-31', '2027-01-10', 'Active');

 update the record using update query
---------------------------------------
 update categories set category_name = 'Events' where category_id = 1;

update notices set notice_title = 'Updated Exam Schedule' where notice_id = 1;

update users set role = 'faculty' where user_id = 1;


join the table using join query
---------------------------------
select notices.*, categories.category_name, users.name
from notices
inner join categories ON notices.category_id=categories.category_id
inner join users ON notices.user_id=users.user_id;

select
    notices.notice_id,
    notices.notice_title,
    notices.notice_description,
    categories.category_name
from notices
inner join categories
on notices.category_id = categories.category_id;

delete the record using delete query
-------------------------------------
delete from notices wher notice_id=1;

delete from categories where category_id=1;

delete from users where user_id=1;


For showing data
-----------------
select * from categories;
select * from notices;
select * from users;

select name from user where user_id=1;
select title from notices where notice_id=3;
select category_name from categories where category_id=3;


