create table if not exists user(
    id int primary key auto_increment,
    username varchar(50) not null unique,
    email varchar(100) not null unique,
    password_hash varchar(255) not null,
    role varchar(20) not null default 'user',
    created_at timestamp default current_timestamp
);

alter table user add column if not exists role varchar(20) not null default 'user';

create table if not exists exercise(
    id int primary key auto_increment,
    user_id int not null,
    name varchar(100) not null,
    description text,
    created_at timestamp default current_timestamp,
    foreign key (user_id) references user(id)
);

create table if not exists workout(
    id int primary key auto_increment,
    user_id int not null,
    name varchar(100) not null,
    created_at timestamp default current_timestamp,
    foreign key (user_id) references user(id)
);

create table if not exists workout_exercise(
    id int primary key auto_increment,
    workout_id int not null,
    exercise_id int not null,
    unique key unique_workout_exercise (workout_id, exercise_id),
    foreign key (workout_id) references workout(id) on delete cascade,
    foreign key (exercise_id) references exercise(id) on delete cascade
);

insert ignore into user (username, email, password_hash, role)
values
    ('demo', 'demo@example.com',
     '$2y$10$M8CCxVlqMf/Liat1dxQt9uvFFNwXIjwLnlnzOuNkTPHu1S7GTAd/W', 'user'),
    ('admin', 'admin@example.com',
     '$2y$10$UX6W5r5LOkgb..iwJ/C6l.LvQ.ubhEwE/Z/Y9sgghapQEBCF78KVW', 'admin');

update user
set email = 'demo@example.com',
    password_hash = '$2y$10$M8CCxVlqMf/Liat1dxQt9uvFFNwXIjwLnlnzOuNkTPHu1S7GTAd/W',
    role = 'user'
where username = 'demo';

update user
set email = 'admin@example.com',
    password_hash = '$2y$10$UX6W5r5LOkgb..iwJ/C6l.LvQ.ubhEwE/Z/Y9sgghapQEBCF78KVW',
    role = 'admin'
where username = 'admin';
