create table user(
     id integer auto_increment primary key,
     first_name varchar(50) not null,
     last_name varchar(50) not null,
     username varchar(200) not null,
     email varchar(50) not null,
     password varchar(255) not null,
     role varchar(20) not null default 'user',
     created_at timestamp default CURRENT_TIMESTAMP
);

create table exercise(
     id integer auto_increment primary key,
     name varchar(50) not null,
     description varchar(500) not null,
     user_id integer not null,
     foreign key (user_id) references user(id) on delete cascade
);