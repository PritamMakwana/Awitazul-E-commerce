<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class QuizSubmissionEmail extends Mailable
{
    use Queueable, SerializesModels;

    public $quizData;

    /**
     * Create a new message instance.
     */
    public function __construct($quizData)
    {
        $this->quizData = $quizData;
    }

    public function build()
    {
        $subject = 'New Quiz Form Submission';

        return $this->subject($subject)
            ->view('emails.quiz-submission')
            ->with([
                'quizData' => $this->quizData,
            ]);
    }
}
