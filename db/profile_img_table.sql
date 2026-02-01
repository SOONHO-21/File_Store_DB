CREATE TABLE profile_img_table (
    id char(20) not null,
    public_id varchar(20) not null,
    file_name VARCHAR(255),
    file_type VARCHAR(255),
    copied_file_name VARCHAR(255),
    file_size INT,
    file_data LONGBLOB,
    regist_day char(20)
);