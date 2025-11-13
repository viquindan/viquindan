import { NgModule } from '@angular/core';
import { RouterModule, Routes } from '@angular/router';
import { QuickSearchComponent } from './components/quick-search/quick-search.component';
import { AdvancedCourseComponent } from './components/advanced-course/advanced-course.component';
import { LessonDisplayComponent } from './components/lesson-display/lesson-display.component';

const routes: Routes = [
  { path: '', component: QuickSearchComponent },
  { path: 'advanced', component: AdvancedCourseComponent },
  { path: 'lesson/:id', component: LessonDisplayComponent },
  { path: '**', redirectTo: '' }
];

@NgModule({
  imports: [RouterModule.forRoot(routes)],
  exports: [RouterModule]
})
export class AppRoutingModule { }
