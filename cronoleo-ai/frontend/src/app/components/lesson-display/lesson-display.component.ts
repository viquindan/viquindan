import { Component, OnInit } from '@angular/core';
import { ActivatedRoute, Router } from '@angular/router';
import { ApiService } from '../../services/api.service';
import { CourseContent, Exercise } from '../../models/course.model';

@Component({
  selector: 'app-lesson-display',
  templateUrl: './lesson-display.component.html',
  styleUrls: ['./lesson-display.component.scss']
})
export class LessonDisplayComponent implements OnInit {
  courseId!: number;
  courseContent: CourseContent | null = null;
  exercises: Exercise[] = [];
  showExercises: boolean = false;
  isLoading: boolean = true;
  currentView: 'content' | 'exercises' = 'content';

  constructor(
    private route: ActivatedRoute,
    private router: Router,
    private apiService: ApiService
  ) { }

  ngOnInit(): void {
    this.route.params.subscribe(params => {
      this.courseId = +params['id'];
      this.loadCourseContent();
    });

    // Check if course data was passed through navigation state
    const navigation = this.router.getCurrentNavigation();
    if (navigation?.extras.state) {
      const courseData = navigation.extras.state['courseData'];
      if (courseData) {
        this.courseContent = courseData.content;
        this.isLoading = false;
      }
    }
  }

  loadCourseContent(): void {
    this.apiService.getCourseContent(this.courseId).subscribe({
      next: (response) => {
        this.courseContent = response.content;
        this.isLoading = false;
      },
      error: (error) => {
        console.error('Error loading course:', error);
        this.isLoading = false;
      }
    });
  }

  onContinueLearning(): void {
    this.isLoading = true;
    this.apiService.continueLearning(this.courseId).subscribe({
      next: (response) => {
        // Append additional content
        if (this.courseContent && response.additionalContent) {
          this.courseContent.mainConcepts = [
            ...this.courseContent.mainConcepts,
            ...response.additionalContent.mainConcepts
          ];
          this.courseContent.practicalExamples = [
            ...this.courseContent.practicalExamples,
            ...response.additionalContent.practicalExamples
          ];
        }
        this.isLoading = false;
      },
      error: (error) => {
        console.error('Error loading additional content:', error);
        this.isLoading = false;
      }
    });
  }

  onStartStandardTest(): void {
    this.isLoading = true;
    this.currentView = 'exercises';
    this.apiService.getStandardTest(this.courseId).subscribe({
      next: (exercises) => {
        this.exercises = exercises;
        this.showExercises = true;
        this.isLoading = false;
      },
      error: (error) => {
        console.error('Error loading exercises:', error);
        this.isLoading = false;
      }
    });
  }

  backToContent(): void {
    this.currentView = 'content';
    this.showExercises = false;
  }
}
