import { Component } from '@angular/core';
import { ApiService } from '../../services/api.service';
import { Router } from '@angular/router';

@Component({
  selector: 'app-quick-search',
  templateUrl: './quick-search.component.html',
  styleUrls: ['./quick-search.component.scss']
})
export class QuickSearchComponent {
  searchTopic: string = '';
  isLoading: boolean = false;
  errorMessage: string = '';

  constructor(
    private apiService: ApiService,
    private router: Router
  ) { }

  onSearch(): void {
    if (!this.searchTopic.trim()) {
      this.errorMessage = 'Por favor, ingresa un tema para aprender';
      return;
    }

    this.isLoading = true;
    this.errorMessage = '';

    this.apiService.quickSearch(this.searchTopic).subscribe({
      next: (response) => {
        this.isLoading = false;
        // Navigate to lesson display with course data
        this.router.navigate(['/lesson', response.courseId], {
          state: { courseData: response }
        });
      },
      error: (error) => {
        this.isLoading = false;
        this.errorMessage = 'Hubo un error al generar el curso. Por favor, intenta de nuevo.';
        console.error('Error:', error);
      }
    });
  }

  onKeyPress(event: KeyboardEvent): void {
    if (event.key === 'Enter') {
      this.onSearch();
    }
  }
}
