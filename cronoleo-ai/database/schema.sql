-- Cronoleo AI Database Schema
-- PostgreSQL

-- Create database (run this separately)
-- CREATE DATABASE cronoleo_ai;

-- Connect to the database
\c cronoleo_ai;

-- Courses table
CREATE TABLE IF NOT EXISTS courses (
    id SERIAL PRIMARY KEY,
    subject VARCHAR(255) NOT NULL,
    topic VARCHAR(255) NOT NULL,
    difficulty VARCHAR(100),
    age_range VARCHAR(50),
    is_gradable BOOLEAN DEFAULT FALSE,
    content TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Exercises table
CREATE TABLE IF NOT EXISTS exercises (
    id SERIAL PRIMARY KEY,
    course_id INTEGER NOT NULL REFERENCES courses(id) ON DELETE CASCADE,
    type VARCHAR(50) NOT NULL,
    question TEXT NOT NULL,
    data JSONB,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Indexes for better performance
CREATE INDEX idx_courses_topic ON courses(topic);
CREATE INDEX idx_courses_subject ON courses(subject);
CREATE INDEX idx_exercises_course_id ON exercises(course_id);
CREATE INDEX idx_exercises_type ON exercises(type);

-- Comments
COMMENT ON TABLE courses IS 'Stores course information and generated content';
COMMENT ON TABLE exercises IS 'Stores exercises generated for each course';

COMMENT ON COLUMN courses.content IS 'JSON content including introduction, concepts, and examples';
COMMENT ON COLUMN exercises.data IS 'JSON data specific to the exercise type';

-- Sample data (optional, for testing)
-- INSERT INTO courses (subject, topic, difficulty, age_range, is_gradable, content)
-- VALUES (
--     'Biología',
--     'Fotosíntesis',
--     'medium',
--     '11-13',
--     false,
--     '{"introduction": "La fotosíntesis es el proceso...", "mainConcepts": [], "practicalExamples": [], "additionalInfo": ""}'
-- );
