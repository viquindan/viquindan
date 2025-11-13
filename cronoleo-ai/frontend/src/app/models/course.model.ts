export interface Course {
  id?: number;
  subject: string;
  topic: string;
  difficulty: string;
  ageRange: string;
  isGradable: boolean;
  exercises: ExerciseRequest[];
  content?: CourseContent;
  createdAt?: Date;
}

export interface CourseContent {
  introduction: string;
  mainConcepts: string[];
  practicalExamples: string[];
  additionalInfo: string;
}

export interface ExerciseRequest {
  type: ExerciseType;
  quantity: number;
}

export enum ExerciseType {
  MULTIPLE_CHOICE = 'multiple_choice',
  TRUE_FALSE = 'true_false',
  FILL_BLANK = 'fill_blank',
  MATCHING = 'matching',
  MEMORY = 'memory',
  WORD_SEARCH = 'word_search',
  SEQUENCE = 'sequence',
  OPEN_QUESTION = 'open_question'
}

export interface Exercise {
  id?: number;
  type: ExerciseType;
  question: string;
  data: any;
  correctAnswer?: any;
}

// Specific exercise data structures
export interface MultipleChoiceData {
  options: string[];
  correctIndex: number;
}

export interface TrueFalseData {
  correctAnswer: boolean;
}

export interface FillBlankData {
  statement: string;
  blanks: string[];
}

export interface MatchingData {
  pairs: MatchingPair[];
}

export interface MatchingPair {
  concept: string;
  imageUrl: string;
}

export interface MemoryData {
  images: string[];
  difficulty: 'low' | 'medium' | 'high';
}

export interface WordSearchData {
  words: string[];
  grid?: string[][];
}

export interface SequenceData {
  words: string[];
  correctOrder: number[];
}

export interface OpenQuestionData {
  expectedAnswer?: string;
}
