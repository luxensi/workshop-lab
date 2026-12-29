CREATE TABLE jobs (
    id integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    model_id integer NOT NULL,
    material varchar(20) NOT NULL,
    grams integer NOT NULL CHECK (grams > 0),
    minutes integer NOT NULL CHECK (minutes > 0)
);

INSERT INTO jobs (model_id, material, grams, minutes) VALUES
    (1, 'PETG', 42, 78),
    (2, 'PLA', 18, 35),
    (3, 'PETG', 96, 182),
    (1, 'PLA', 39, 65);
