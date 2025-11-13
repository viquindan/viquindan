import { NgModule } from '@angular/core';
import { BrowserModule } from '@angular/platform-browser';
import { FormsModule } from '@angular/forms';
import { HttpClientModule } from '@angular/common/http';

import { AppRoutingModule } from './app-routing.module';
import { AppComponent } from './app.component';
import { QuickSearchComponent } from './components/quick-search/quick-search.component';
import { AdvancedCourseComponent } from './components/advanced-course/advanced-course.component';
import { LessonDisplayComponent } from './components/lesson-display/lesson-display.component';
import { MultipleChoiceComponent } from './components/exercises/multiple-choice/multiple-choice.component';
import { TrueFalseComponent } from './components/exercises/true-false/true-false.component';
import { FillBlankComponent } from './components/exercises/fill-blank/fill-blank.component';
import { MatchingComponent } from './components/exercises/matching/matching.component';
import { MemoryComponent } from './components/exercises/memory/memory.component';
import { WordSearchComponent } from './components/exercises/word-search/word-search.component';
import { SequenceComponent } from './components/exercises/sequence/sequence.component';
import { OpenQuestionComponent } from './components/exercises/open-question/open-question.component';

@NgModule({
  declarations: [
    AppComponent,
    QuickSearchComponent,
    AdvancedCourseComponent,
    LessonDisplayComponent,
    MultipleChoiceComponent,
    TrueFalseComponent,
    FillBlankComponent,
    MatchingComponent,
    MemoryComponent,
    WordSearchComponent,
    SequenceComponent,
    OpenQuestionComponent
  ],
  imports: [
    BrowserModule,
    AppRoutingModule,
    FormsModule,
    HttpClientModule
  ],
  providers: [],
  bootstrap: [AppComponent]
})
export class AppModule { }
