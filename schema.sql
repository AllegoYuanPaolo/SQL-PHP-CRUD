
CREATE TABLE cars (
    car_id INT auto_increment primary key,
    brand VARCHAR(64) not null,
    model VARCHAR(64),
    driver_id int not null,
    foreign key (driver_id) references users(driver_id) on delete cascade
);

CREATE TABLE users (
    driver_id INT auto_increment primary key,
    name varchar(64) not null unique,
    team varchar(64) not null,
    password varchar(255) not null
);