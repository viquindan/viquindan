import { Component, Input } from '@angular/core';

@Component({
  selector: 'app-word-search',
  templateUrl: './word-search.component.html',
  styleUrls: ['./word-search.component.scss']
})
export class WordSearchComponent {
  @Input() exercise: any;
}
