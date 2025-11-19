# 🤖 AI Agent Learning Guide

**A comprehensive guide to understanding and building AI Agents with Symfony AI**

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](http://makeapullrequest.com)

---

## 📚 What's Inside?

This repository contains a complete, hands-on learning guide for building AI Agents. Whether you're a beginner or looking to level up your AI development skills, you'll find everything you need here.

### 📖 Learning Materials

1. **[LEARNING_AI_AGENTS.md](LEARNING_AI_AGENTS.md)** - Complete Guide
   - 📝 What AI Agents are and how they work
   - 🎯 Step-by-step tutorials (Beginner → Advanced)
   - 💡 Real-world examples and patterns
   - 🛠️ Built-in tools you can use
   - 🎓 Best practices and learning path
   - 🚀 Practice project ideas

2. **[QUICK_REFERENCE.md](QUICK_REFERENCE.md)** - Quick Lookup
   - ⚡ Essential code patterns
   - 🔧 Common tool implementations
   - 🐛 Debugging tips
   - 📋 Cheat sheets
   - 💬 Vocabulary reference

3. **[AI_AGENT_ARCHITECTURE.md](AI_AGENT_ARCHITECTURE.md)** - Visual Guide
   - 🏗️ Architecture diagrams
   - 🔄 Request flow visualization
   - 🧩 Component breakdown
   - 🔀 Different agent patterns
   - 📦 Project structure maps

### 💻 Code Examples

- **[examples/research-assistant-agent.php](examples/research-assistant-agent.php)**
  - Advanced agent with conversation memory
  - Multiple specialized tools
  - Complex multi-step workflows

---

## 🎯 What You'll Learn

### Beginner Level
- ✅ Understanding AI Agents conceptually
- ✅ Creating your first agent
- ✅ Building custom tools
- ✅ Testing and debugging

### Intermediate Level
- ✅ Multi-method tools
- ✅ Conversation memory management
- ✅ Using built-in tools (Wikipedia, Weather, etc.)
- ✅ Error handling strategies

### Advanced Level
- ✅ RAG (Retrieval-Augmented Generation)
- ✅ Agent-in-agent systems
- ✅ Event-driven tool execution
- ✅ Production-ready patterns

---

## 🚀 Quick Start

### Prerequisites

- PHP 8.4+
- Symfony AI Bundle (`symfony/ai-agent`)
- OpenAI API Key (or other LLM provider)

### Installation

```bash
# Install Symfony AI
composer require symfony/ai-agent

# Set your API key
export OPENAI_API_KEY='your-api-key-here'
```

### Your First Agent

```php
<?php

use Symfony\AI\Agent\Agent;
use Symfony\AI\Platform\Bridge\OpenAi\Gpt;
use Symfony\AI\Platform\Bridge\OpenAi\PlatformFactory;
use Symfony\AI\Platform\Message\Message;
use Symfony\AI\Platform\Message\MessageBag;

// Setup
$platform = PlatformFactory::create($apiKey);
$model = new Gpt(Gpt::GPT_4O_MINI);
$agent = new Agent($platform, $model);

// Use
$messages = new MessageBag(
    Message::ofUser('Explain what an AI agent is in simple terms')
);

$result = $agent->call($messages);
echo $result->getContent();
```

---

## 📖 Learning Path

### Step 1: Understand the Basics (30 mins)
Read [LEARNING_AI_AGENTS.md](LEARNING_AI_AGENTS.md) - Focus on:
- "What is an AI Agent?" section
- "Core Concepts" section
- "How to Create Your First Agent" section

### Step 2: See the Architecture (15 mins)
Read [AI_AGENT_ARCHITECTURE.md](AI_AGENT_ARCHITECTURE.md):
- Understand the component interactions
- Follow the request flow diagram
- Learn different agent patterns

### Step 3: Build Something (1-2 hours)
Start with simple examples and gradually increase complexity:
1. Basic agent (no tools)
2. Agent with a calculator tool
3. Agent with multiple tools
4. Agent with conversation memory

### Step 4: Reference as Needed
Use [QUICK_REFERENCE.md](QUICK_REFERENCE.md) for:
- Code snippets
- Common patterns
- Troubleshooting

### Step 5: Advanced Projects
Try the [examples/research-assistant-agent.php](examples/research-assistant-agent.php) and build:
- Personal assistant
- Research tool
- Code helper
- Customer support bot

---

## 🛠️ Key Concepts

### What is an AI Agent?

An **AI Agent** is an intelligent system that combines:
- 🧠 **LLM** (Large Language Model) - The brain
- 🔧 **Tools** - Functions it can execute
- 💾 **Memory** - Conversation history
- 🎯 **Goals** - Tasks to accomplish

### Core Architecture

```
User Input → Agent → LLM (decides what to do)
                ↓
              Tools (executes actions)
                ↓
            Response → User
```

### Simple Example: Calculator Tool

```php
use Symfony\AI\Agent\Toolbox\Attribute\AsTool;

#[AsTool('calculate', 'Performs math calculations')]
class Calculator
{
    public function __invoke(float $a, float $b, string $op): float
    {
        return match($op) {
            'add' => $a + $b,
            'multiply' => $a * $b,
            'subtract' => $a - $b,
            'divide' => $b != 0 ? $a / $b : 0,
        };
    }
}
```

---

## 🎓 Practice Projects

Start building these to solidify your learning:

### Beginner Projects
- [ ] **Calculator Agent** - Basic math operations
- [ ] **Time Assistant** - Current time in different timezones
- [ ] **Q&A Bot** - Answer questions from a knowledge base

### Intermediate Projects
- [ ] **Note Taker** - Save and retrieve notes
- [ ] **Weather Assistant** - Get weather + recommendations
- [ ] **Code Helper** - Explain code concepts with examples

### Advanced Projects
- [ ] **Research Assistant** - Multi-source information gathering
- [ ] **Task Automation** - Execute complex workflows
- [ ] **RAG Chatbot** - Knowledge base with vector search
- [ ] **Multi-Agent System** - Specialized agents working together

---

## 🌟 Features Covered

- ✅ Agent creation and configuration
- ✅ Custom tool development
- ✅ Multi-method tools
- ✅ Tool parameter validation
- ✅ Conversation memory
- ✅ Input/Output processors
- ✅ Error handling
- ✅ Logging and debugging
- ✅ Built-in tools (Wikipedia, Weather, etc.)
- ✅ RAG patterns
- ✅ Agent-in-agent systems
- ✅ Event-driven execution
- ✅ Streaming responses
- ✅ Production best practices

---

## 📚 Additional Resources

### Official Documentation
- [Symfony AI Bundle](https://github.com/symfony/ai)
- [Symfony AI Documentation](https://symfony.com/doc/current/ai.html)

### Related Projects
- [OpenAI API](https://platform.openai.com/docs)
- [Anthropic Claude](https://docs.anthropic.com)
- [ChromaDB](https://www.trychroma.com/)

### Community
- [Symfony Slack](https://symfony.com/slack)
- [Symfony Forums](https://symfony.com/forum)

---

## 🤝 Contributing

Contributions are welcome! If you have:
- 📝 Better examples
- 🐛 Bug fixes
- 📖 Documentation improvements
- 💡 New learning materials

Please feel free to:
1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Submit a pull request

---

## 📝 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

---

## 👨‍💻 Author

Created with ❤️ to help developers learn AI Agents

---

## 🙏 Acknowledgments

- Symfony AI team for the amazing framework
- OpenAI for GPT models
- The PHP community for continuous support

---

## 🗺️ Navigation

- **Start Here**: [LEARNING_AI_AGENTS.md](LEARNING_AI_AGENTS.md)
- **Quick Lookup**: [QUICK_REFERENCE.md](QUICK_REFERENCE.md)
- **Architecture**: [AI_AGENT_ARCHITECTURE.md](AI_AGENT_ARCHITECTURE.md)
- **Examples**: [examples/](examples/)

---

## ⭐ Show Your Support

If you find this helpful, please consider:
- ⭐ Starring this repository
- 🐦 Sharing it with others
- 💬 Providing feedback
- 🤝 Contributing improvements

---

**Happy Learning! 🚀**

Build amazing AI agents and transform your applications with intelligent automation!
