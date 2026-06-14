<?php

namespace App\Contracts;

use App\Models\SessionAsesmen;
use Illuminate\Support\Collection;

interface AiServiceInterface
{
    /**
     * Build the system prompt for the chatbot.
     *
     * @param SessionAsesmen $session The current assessment session
     * @param Collection $questions Active assessment questions
     * @return string The complete system prompt
     */
    public function buildSystemPrompt(SessionAsesmen $session, Collection $questions): string;

    /**
     * Send a message to the AI and get a response.
     *
     * @param array $history Chat history in Gemini format
     * @param string $systemPrompt The system prompt
     * @return array Response with: message, stage, stage_number, is_end
     */
    public function chat(array $history, string $systemPrompt): array;

    /**
     * Analyze the affective level from a completed chat session.
     *
     * @param string $chatHistory Full chat history as text
     * @param string $context Session context (subject, topic)
     * @return array Analysis with: level, confidence, summary, evidence
     */
    public function analyzeAffective(string $chatHistory, string $context): array;
}
