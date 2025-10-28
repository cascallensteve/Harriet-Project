-- Create Results Table for storing student exam results
CREATE TABLE IF NOT EXISTS results (
    result_id INT PRIMARY KEY AUTO_INCREMENT,
    student_id INT NOT NULL,
    exam_id INT NOT NULL,
    marks_obtained DECIMAL(10, 2) NOT NULL,
    total_marks DECIMAL(10, 2) NOT NULL,
    grade VARCHAR(2) NOT NULL,
    remarks TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    
    FOREIGN KEY (student_id) REFERENCES students(id) ON DELETE CASCADE,
    FOREIGN KEY (exam_id) REFERENCES exams(id) ON DELETE CASCADE,
    UNIQUE KEY unique_student_exam (student_id, exam_id)
);

-- Create index for faster queries
CREATE INDEX idx_student_id ON results(student_id);
CREATE INDEX idx_exam_id ON results(exam_id);
CREATE INDEX idx_grade ON results(grade);
