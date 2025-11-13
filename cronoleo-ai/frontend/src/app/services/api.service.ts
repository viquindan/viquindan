import { Injectable } from '@angular/core';
import { HttpClient, HttpHeaders } from '@angular/common/http';
import { Observable } from 'rxjs';
import { Course, Exercise } from '../models/course.model';
import { environment } from '../../environments/environment';

@Injectable({
  providedIn: 'root'
})
export class ApiService {
  private apiUrl = environment.apiUrl;

  constructor(private http: HttpClient) { }

  // Quick search - generate course from simple topic
  quickSearch(topic: string): Observable<any> {
    return this.http.post(`${this.apiUrl}/course/quick-search`, { topic });
  }

  // Advanced - create custom course
  createCourse(course: Course): Observable<any> {
    return this.http.post(`${this.apiUrl}/course/create`, course);
  }

  // Get course content
  getCourseContent(courseId: number): Observable<any> {
    return this.http.get(`${this.apiUrl}/course/${courseId}`);
  }

  // Generate exercises for a course
  generateExercises(courseId: number, exerciseRequests: any[]): Observable<Exercise[]> {
    return this.http.post<Exercise[]>(`${this.apiUrl}/exercises/generate`, {
      courseId,
      exercises: exerciseRequests
    });
  }

  // Get standard test (8 multiple choice + 2 true/false)
  getStandardTest(courseId: number): Observable<Exercise[]> {
    return this.http.get<Exercise[]>(`${this.apiUrl}/exercises/standard-test/${courseId}`);
  }

  // Submit exercise answers
  submitAnswers(courseId: number, answers: any[]): Observable<any> {
    return this.http.post(`${this.apiUrl}/exercises/submit`, {
      courseId,
      answers
    });
  }

  // Continue learning - get more content
  continueLearning(courseId: number): Observable<any> {
    return this.http.get(`${this.apiUrl}/course/continue/${courseId}`);
  }
}
