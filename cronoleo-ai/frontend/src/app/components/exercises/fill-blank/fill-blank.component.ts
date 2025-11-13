import { Component, Input } from '@angular/core';

@Component({
  selector: 'app-fill-blank',
  templateUrl: './fill-blank.component.html',
  styleUrls: ['./fill-blank.component.scss']
})
export class FillBlankComponent {
  @Input() exercise: any;
}
