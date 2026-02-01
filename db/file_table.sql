CREATE TABLE file_table (
    id char(20) not null,
    board_num INT NOT NULL,
    file_name VARCHAR(255),
    file_type VARCHAR(255),
    copied_file_name VARCHAR(255),
    file_size INT,
    file_data LONGBLOB,
    regist_day char(20),
    FOREIGN KEY (board_num) REFERENCES board(num)
);