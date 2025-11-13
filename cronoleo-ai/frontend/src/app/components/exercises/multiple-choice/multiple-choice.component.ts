import { Component, Input } from '@angular/core';
import { Exercise } from '../../../models/course.model';

@Component({
  selector: 'app-multiple-choice',
  templateUrl: './multiple-choice.component.html',
  styleUrls: ['./multiple-choice.component.scss']
})
export class MultipleChoiceComponent {
  @Input() exercise!: Exercise;
  selectedAnswer: number | null = null;

  selectAnswer(index: number): void {
    this.selectedAnswer = index;
  }

  getOptionLetter(index: number): string {
    return String.fromCharCode(65 + index); // A, B, C, D
  }
}
