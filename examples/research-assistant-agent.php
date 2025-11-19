<?php

/*
 * Advanced AI Agent Example - Building a Research Assistant
 * 
 * This example demonstrates:
 * 1. Agent with memory (conversation history)
 * 2. Multiple specialized tools
 * 3. Complex multi-step reasoning
 * 4. Error handling
 */

require_once __DIR__.'/bootstrap.php';

use Symfony\AI\Agent\Agent;
use Symfony\AI\Agent\Toolbox\AgentProcessor;
use Symfony\AI\Agent\Toolbox\Attribute\AsTool;
use Symfony\AI\Agent\Toolbox\Toolbox;
use Symfony\AI\Platform\Bridge\OpenAi\Gpt;
use Symfony\AI\Platform\Bridge\OpenAi\PlatformFactory;
use Symfony\AI\Platform\Message\Message;
use Symfony\AI\Platform\Message\MessageBag;
use Symfony\Component\Clock\Clock;

// ===================================
// Advanced Tools for Research
// ===================================

/**
 * Simulates a knowledge base search
 */
#[AsTool('search_knowledge_base', description: 'Searches the knowledge base for information on a topic')]
class KnowledgeBase
{
    private array $articles = [
        'ai' => [
            'title' => 'Artificial Intelligence',
            'content' => 'AI is the simulation of human intelligence by machines. It includes machine learning, deep learning, and natural language processing.',
            'tags' => ['technology', 'computer science', 'machine learning'],
        ],
        'agents' => [
            'title' => 'AI Agents',
            'content' => 'AI agents are autonomous systems that can perceive their environment, make decisions, and take actions to achieve goals. They use tools to interact with external systems.',
            'tags' => ['ai', 'automation', 'intelligent systems'],
        ],
        'php' => [
            'title' => 'PHP Programming',
            'content' => 'PHP is a popular server-side scripting language. It is widely used for web development and powers major platforms like WordPress and Facebook.',
            'tags' => ['programming', 'web development', 'backend'],
        ],
        'symfony' => [
            'title' => 'Symfony Framework',
            'content' => 'Symfony is a robust PHP framework for building web applications. It provides reusable components and follows best practices.',
            'tags' => ['php', 'framework', 'web development'],
        ],
    ];

    /**
     * @param string $topic The topic to search for in the knowledge base
     */
    public function __invoke(string $topic): array
    {
        $topic = strtolower($topic);
        
        // Exact match
        if (isset($this->articles[$topic])) {
            return $this->articles[$topic];
        }
        
        // Search in content
        $results = [];
        foreach ($this->articles as $key => $article) {
            if (str_contains(strtolower($article['content']), $topic) || 
                str_contains(strtolower($article['title']), $topic)) {
                $results[] = $article;
            }
        }
        
        if (empty($results)) {
            return ['error' => "No articles found for topic: $topic"];
        }
        
        return count($results) === 1 ? $results[0] : ['results' => $results];
    }
}

/**
 * Saves notes from the conversation
 */
#[AsTool('save_note', description: 'Saves a note or finding from the research', method: 'save')]
#[AsTool('get_notes', description: 'Retrieves all saved notes', method: 'getAll')]
#[AsTool('clear_notes', description: 'Clears all saved notes', method: 'clear')]
class NoteTaker
{
    private array $notes = [];

    /**
     * @param string $content The note content to save
     * @param string $category Optional category for the note
     */
    public function save(string $content, string $category = 'general'): string
    {
        $this->notes[] = [
            'content' => $content,
            'category' => $category,
            'timestamp' => date('Y-m-d H:i:s'),
        ];
        return "Note saved successfully in category: $category";
    }

    public function getAll(): array
    {
        if (empty($this->notes)) {
            return ['message' => 'No notes saved yet'];
        }
        return $this->notes;
    }

    public function clear(): string
    {
        $count = count($this->notes);
        $this->notes = [];
        return "Cleared $count notes";
    }
}

/**
 * Analyzes and summarizes text
 */
#[AsTool('analyze_text', description: 'Analyzes text and provides statistics', method: 'analyze')]
#[AsTool('summarize_text', description: 'Creates a brief summary of text', method: 'summarize')]
class TextAnalyzer
{
    /**
     * @param string $text The text to analyze
     */
    public function analyze(string $text): array
    {
        return [
            'word_count' => str_word_count($text),
            'character_count' => strlen($text),
            'sentence_count' => substr_count($text, '.') + substr_count($text, '!') + substr_count($text, '?'),
            'avg_word_length' => strlen($text) / max(str_word_count($text), 1),
        ];
    }

    /**
     * @param string $text The text to summarize
     * @param int $maxWords Maximum words in summary (default: 50)
     */
    public function summarize(string $text, int $maxWords = 50): string
    {
        $words = explode(' ', $text);
        if (count($words) <= $maxWords) {
            return $text;
        }
        return implode(' ', array_slice($words, 0, $maxWords)) . '...';
    }
}

// ===================================
// Create Research Assistant Agent
// ===================================

echo "🔬 Creating Research Assistant Agent...\n\n";

$platform = PlatformFactory::create(env('OPENAI_API_KEY'), http_client());
$model = new Gpt(Gpt::GPT_4O_MINI);

// Initialize tools
$knowledgeBase = new KnowledgeBase();
$noteTaker = new NoteTaker();
$textAnalyzer = new TextAnalyzer();
$clock = new Clock();

// Create toolbox
$toolbox = new Toolbox([
    $knowledgeBase,
    $noteTaker, 
    $textAnalyzer,
    $clock,
], logger: logger());

$processor = new AgentProcessor($toolbox);

// Create agent with specific system prompt
$systemPrompt = <<<PROMPT
You are a research assistant with access to several tools:
1. search_knowledge_base - Search for information on topics
2. save_note - Save important findings
3. get_notes - View all saved notes
4. clear_notes - Clear your notes
5. analyze_text - Get statistics about text
6. summarize_text - Create summaries
7. now - Get current date/time

When conducting research:
- First search the knowledge base for relevant information
- Save important findings as notes with appropriate categories
- Provide clear, well-organized responses
- Cite your sources when possible
- If asked about your notes, retrieve and present them clearly

Be thorough and systematic in your research approach.
PROMPT;

$agent = new Agent(
    $platform, 
    $model, 
    inputProcessors: [$processor],
    outputProcessors: [$processor],
    logger: logger()
);

echo "✅ Research Assistant ready!\n";
echo "Available tools: Knowledge Base, Note Taker, Text Analyzer, Clock\n\n";

// ===================================
// Simulate Research Session
// ===================================

$researchTasks = [
    [
        'task' => "Research what AI agents are and save the key points",
        'description' => "This will demonstrate: search → save notes"
    ],
    [
        'task' => "Find information about PHP and Symfony, then summarize what you found",
        'description' => "This will demonstrate: multiple searches → summarization"
    ],
    [
        'task' => "Show me all the notes you've saved so far",
        'description' => "This will demonstrate: retrieving saved information"
    ],
    [
        'task' => "Analyze this text: 'Artificial Intelligence is transforming the world. Machine learning enables computers to learn from data. Deep learning uses neural networks for complex tasks.'",
        'description' => "This will demonstrate: text analysis"
    ],
];

// Keep conversation history
$conversationHistory = new MessageBag(Message::forSystem($systemPrompt));

echo "📋 Starting Research Session:\n";
echo str_repeat("=", 70)."\n\n";

foreach ($researchTasks as $index => $task) {
    echo "Task ".($index + 1).": {$task['task']}\n";
    echo "Purpose: {$task['description']}\n";
    echo str_repeat("-", 70)."\n";
    
    // Add user message to history
    $conversationHistory->add(Message::ofUser($task['task']));
    
    try {
        // Agent processes with full conversation history
        $result = $agent->call($conversationHistory);
        
        // Add response to history
        $conversationHistory->add(Message::ofAssistant($result->getContent()));
        
        echo "Response:\n".$result->getContent()."\n\n";
    } catch (\Exception $e) {
        echo "Error: ".$e->getMessage()."\n\n";
    }
    
    sleep(2); // Be nice to the API
}

echo str_repeat("=", 70)."\n";
echo "✅ Research session completed!\n\n";

// ===================================
// Interactive Research Mode
// ===================================

echo "💬 Interactive Research Mode (type 'exit' to quit)\n";
echo "💡 Try: 'search for symfony', 'save that as a note', 'show my notes'\n";
echo str_repeat("=", 70)."\n\n";

while (true) {
    echo "You: ";
    $input = trim(fgets(STDIN));
    
    if (empty($input)) {
        continue;
    }
    
    if (in_array(strtolower($input), ['exit', 'quit', 'bye'])) {
        echo "\n📊 Session Summary:\n";
        echo "Total messages in conversation: ".count($conversationHistory->all())."\n";
        echo "👋 Goodbye!\n";
        break;
    }
    
    $conversationHistory->add(Message::ofUser($input));
    
    try {
        $result = $agent->call($conversationHistory);
        $conversationHistory->add(Message::ofAssistant($result->getContent()));
        
        echo "\nAssistant: ".$result->getContent()."\n\n";
    } catch (\Exception $e) {
        echo "Error: ".$e->getMessage()."\n\n";
    }
}

echo "\n💡 Learning Points:\n";
echo "   - Agents can maintain conversation history\n";
echo "   - Multiple tools can be chained together\n";
echo "   - Context is preserved across multiple interactions\n";
echo "   - Tools can store state (like notes)\n";
echo "   - Complex research workflows are possible\n";
