import { Component, Input } from '@angular/core';

@Component({
  selector: 'app-open-question',
  templateUrl: './open-question.component.html',
  styleUrls: ['./open-question.component.scss']
})
export class OpenQuestionComponent {
  @Input() exercise: any;
}
