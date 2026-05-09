-- HR Data CRUD PostgreSQL schema with sample data
-- Import this file after creating and selecting the `hr_data` database.

BEGIN;

DROP TABLE IF EXISTS attendances;
DROP TABLE IF EXISTS employees;
DROP TABLE IF EXISTS departments;

CREATE TABLE departments (
    id uuid PRIMARY KEY,
    dept_name varchar(50) NOT NULL,
    created_at timestamp(0) without time zone NULL,
    updated_at timestamp(0) without time zone NULL
);

CREATE TABLE employees (
    id uuid PRIMARY KEY,
    nik varchar(13) NOT NULL,
    full_name varchar(50) NOT NULL,
    dept_id uuid NOT NULL,
    designation varchar(50) NOT NULL,
    gender varchar(6) NOT NULL,
    birth_place varchar(50) NOT NULL,
    birth_date date NOT NULL,
    phone_no varchar(13) NOT NULL,
    join_date date NOT NULL,
    join_end date NULL,
    created_at timestamp(0) without time zone NULL,
    updated_at timestamp(0) without time zone NULL,
    CONSTRAINT employees_nik_unique UNIQUE (nik),
    CONSTRAINT employees_dept_id_foreign FOREIGN KEY (dept_id) REFERENCES departments (id)
);

CREATE TABLE attendances (
    id uuid PRIMARY KEY,
    employee_id uuid NOT NULL,
    time_in timestamp(0) without time zone NOT NULL,
    time_out timestamp(0) without time zone NULL,
    created_at timestamp(0) without time zone NULL,
    updated_at timestamp(0) without time zone NULL,
    CONSTRAINT attendances_employee_id_foreign FOREIGN KEY (employee_id) REFERENCES employees (id) ON DELETE CASCADE
);

INSERT INTO departments (id, dept_name, created_at, updated_at) VALUES
    ('6f1c6b8f-8f3c-4cc8-9f65-4c87d7fef101', 'Human Resources', '2026-05-09 10:00:00', '2026-05-09 10:00:00'),
    ('2c5f0f5b-6f2f-4e5f-8b2b-2d3419f08d52', 'Finance', '2026-05-09 10:00:00', '2026-05-09 10:00:00'),
    ('9a7b3c44-57e8-4e2e-8f61-6b4fb43f7a63', 'Engineering', '2026-05-09 10:00:00', '2026-05-09 10:00:00'),
    ('d4e2a1b7-93c5-4f0b-b1e3-8a6c2d7f9b74', 'Operations', '2026-05-09 10:00:00', '2026-05-09 10:00:00'),
    ('f8b4d2c6-1a9e-4b7f-96c3-5d2e8a1f0c85', 'Sales', '2026-05-09 10:00:00', '2026-05-09 10:00:00');

INSERT INTO employees (
    id,
    nik,
    full_name,
    dept_id,
    designation,
    gender,
    birth_place,
    birth_date,
    phone_no,
    join_date,
    join_end,
    created_at,
    updated_at
) VALUES
    ('09bbf244-e987-4424-98b9-9ef40b4e8a7f', '3174011403920', 'Andi Pratama', '6f1c6b8f-8f3c-4cc8-9f65-4c87d7fef101', 'HR Officer', 'Male', 'Jakarta', '1992-03-14', '0812345678901', '2021-01-10', NULL, '2026-05-09 10:05:00', '2026-05-09 10:05:00'),
    ('fe637116-3aa0-4afd-802e-d80e8fdedeca', '3273012207940', 'Siti Rahmawati', '2c5f0f5b-6f2f-4e5f-8b2b-2d3419f08d52', 'Finance Analyst', 'Female', 'Bandung', '1994-07-22', '0812345678902', '2022-05-02', NULL, '2026-05-09 10:06:00', '2026-05-09 10:06:00'),
    ('822f5ee9-ead5-4af0-bca0-8dc7f699ee3b', '3374010911900', 'Budi Santoso', '9a7b3c44-57e8-4e2e-8f61-6b4fb43f7a63', 'Backend Engineer', 'Male', 'Semarang', '1990-11-09', '0812345678903', '2020-08-17', NULL, '2026-05-09 10:07:00', '2026-05-09 10:07:00'),
    ('fb6bdad1-3e74-4801-9e48-e0b1afa62701', '3471013001890', 'Dewi Lestari', 'd4e2a1b7-93c5-4f0b-b1e3-8a6c2d7f9b74', 'Operations Supervisor', 'Female', 'Yogyakarta', '1989-01-30', '0812345678904', '2019-09-01', NULL, '2026-05-09 10:08:00', '2026-05-09 10:08:00');

INSERT INTO attendances (id, employee_id, time_in, time_out, created_at, updated_at) VALUES
    ('5f8a1b24-c6d3-4e9a-8b2f-1d7c9e4a3f10', '09bbf244-e987-4424-98b9-9ef40b4e8a7f', '2026-05-01 08:00:00', '2026-05-01 17:10:00', '2026-05-09 10:15:00', '2026-05-09 10:15:00'),
    ('a7c3d942-1f6e-4b8d-9c25-6e4f1a2b7d33', 'fe637116-3aa0-4afd-802e-d80e8fdedeca', '2026-05-01 08:12:00', '2026-05-01 17:05:00', '2026-05-09 10:16:00', '2026-05-09 10:16:00'),
    ('c1e4f7a8-2b5d-4c93-8a6f-3d9b7e1c4a52', '822f5ee9-ead5-4af0-bca0-8dc7f699ee3b', '2026-05-02 08:03:00', '2026-05-02 17:02:00', '2026-05-09 10:17:00', '2026-05-09 10:17:00'),
    ('e9b2c6d1-4a7f-45c8-9d31-7f2a5c8e1b64', 'fb6bdad1-3e74-4801-9e48-e0b1afa62701', '2026-05-02 08:15:00', NULL, '2026-05-09 10:18:00', '2026-05-09 10:18:00');

COMMIT;
