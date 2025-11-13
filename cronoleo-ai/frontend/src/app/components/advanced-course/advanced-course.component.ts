import { Component } from '@angular/core';
import { Router } from '@angular/router';
import { ApiService } from '../../services/api.service';
import { Course, ExerciseRequest, ExerciseType } from '../../models/course.model';

interface ExerciseTypeOption {
  type: ExerciseType;
  name: string;
  quantity: number;
}

@Component({
  selector: 'app-advanced-course',
  templateUrl: './advanced-course.component.html',
  styleUrls: ['./advanced-course.component.scss']
})
export class AdvancedCourseComponent {
  course: Course = {
    subject: '',
    topic: '',
    difficulty: '',
    ageRange: '',
    isGradable: false,
    exercises: []
  };

  exerciseTypes: ExerciseTypeOption[] = [
    { type: ExerciseType.MULTIPLE_CHOICE, name: 'Opción Múltiple', quantity: 0 },
    { type: ExerciseType.TRUE_FALSE, name: 'Verdadero/Falso', quantity: 0 },
    { type: ExerciseType.FILL_BLANK, name: 'Completar el Espacio', quantity: 0 },
    { type: ExerciseType.MATCHING, name: 'Emparejar', quantity: 0 },
    { type: ExerciseType.MEMORY, name: 'Memoria', quantity: 0 },
    { type: ExerciseType.WORD_SEARCH, name: 'Sopa de Letras', quantity: 0 },
    { type: ExerciseType.SEQUENCE, name: 'Secuencia', quantity: 0 },
    { type: ExerciseType.OPEN_QUESTION, name: 'Pregunta Abierta', quantity: 0 }
  ];

  difficultyLevels = [
    { value: '5-7', label: '5-7 años (Básico)' },
    { value: '8-10', label: '8-10 años (Intermedio)' },
    { value: '11-13', label: '11-13 años (Intermedio-Avanzado)' },
    { value: '14-16', label: '14-16 años (Avanzado)' },
    { value: '17+', label: '17+ años (Universitario)' }
  ];

  isLoading: boolean = false;
  errorMessage: string = '';

  constructor(
    private apiService: ApiService,
    private router: Router
  ) { }

  getTotalExercises(): number {
    return this.exerciseTypes.reduce((sum, ex) => sum + ex.quantity, 0);
  }

  incrementExercise(exercise: ExerciseTypeOption): void {
    exercise.quantity++;
  }

  decrementExercise(exercise: ExerciseTypeOption): void {
    if (exercise.quantity > 0) {
      exercise.quantity--;
    }
  }

  isFormValid(): boolean {
    return !!(
      this.course.subject.trim() &&
      this.course.topic.trim() &&
      this.course.difficulty &&
      this.course.ageRange &&
      this.getTotalExercises() > 0
    );
  }

  onSubmit(): void {
    if (!this.isFormValid()) {
      this.errorMessage = 'Por favor, completa todos los campos obligatorios y selecciona al menos un ejercicio';
      return;
    }

    // Build exercise requests array
    this.course.exercises = this.exerciseTypes
      .filter(ex => ex.quantity > 0)
      .map(ex => ({
        type: ex.type,
        quantity: ex.quantity
      }));

    this.isLoading = true;
    this.errorMessage = '';

    this.apiService.createCourse(this.course).subscribe({
      next: (response) => {
        this.isLoading = false;
        // Navigate to lesson display
        this.router.navigate(['/lesson', response.courseId], {
          state: { courseData: response }
        });
      },
      error: (error) => {
        this.isLoading = false;
        this.errorMessage = 'Hubo un error al crear el curso. Por favor, intenta de nuevo.';
        console.error('Error:', error);
      }
    });
  }
}
