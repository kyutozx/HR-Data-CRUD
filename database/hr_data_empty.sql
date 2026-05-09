-- HR Data CRUD PostgreSQL schema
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

COMMIT;
