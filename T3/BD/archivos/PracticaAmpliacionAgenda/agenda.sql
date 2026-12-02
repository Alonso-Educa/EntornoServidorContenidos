create database if not exists agenda default character set utf8mb4;
create user if not exists agenda identified by 'agenda';
grant all on agenda.* to agenda;
use agenda;

drop table if exists agenda;

create table agenda(
    nombre VARCHAR(255) not null primary key,
    telefono int(9) not null
) engine=innodb default charset=utf8mb4;

insert into agenda (nombre,telefono) values
("alonso",612345667),
("juan",912345667),
("mayka",712345667),
("mauro",622345667),
("daniel",632345667);