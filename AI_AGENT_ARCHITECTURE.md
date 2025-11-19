# AI Agent Architecture - Visual Guide

## 🏗️ High-Level Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                          USER                                │
│                     (Your Application)                       │
└─────────────────────┬───────────────────────────────────────┘
                      │
                      │ "What's the weather in Berlin?"
                      ↓
┌─────────────────────────────────────────────────────────────┐
│                         AGENT                                │
│  ┌───────────────────────────────────────────────────────┐  │
│  │            Input Processors (Middleware)              │  │
│  │  - System Prompt Injection                            │  │
│  │  - Message Formatting                                 │  │
│  │  - Tool Registration                                  │  │
│  └───────────────────────────────────────────────────────┘  │
│                           ↓                                  │
│  ┌───────────────────────────────────────────────────────┐  │
│  │                  Message History                      │  │
│  │  [System] You are a helpful assistant                 │  │
│  │  [User] What's the weather in Berlin?                 │  │
│  └───────────────────────────────────────────────────────┘  │
│                           ↓                                  │
│  ┌───────────────────────────────────────────────────────┐  │
│  │                   PLATFORM                            │  │
│  │                (OpenAI, Anthropic)                    │  │
│  └───────────────────────────────────────────────────────┘  │
└──────────────────────┬───────────────────┬──────────────────┘
                       │                   │
              "Use weather tool"    "Here's the answer"
                       │                   │
                       ↓                   ↓
┌────────────────────────────┐   ┌──────────────────────────┐
│        TOOLBOX             │   │   OUTPUT PROCESSORS      │
│  ┌──────────────────────┐  │   │  - Format Response       │
│  │   Weather Tool       │  │   │  - Add Metadata          │
│  │   Calculator         │  │   │  - Log Results           │
│  │   Database Query     │  │   └──────────────────────────┘
│  │   Wikipedia Search   │  │              │
│  └──────────────────────┘  │              ↓
│           ↓                │         Response
│   Executes & Returns       │              │
└────────────────────────────┘              ↓
                                         USER
```

---

## 🔄 Request Flow (Detailed)

```
STEP 1: User Sends Message
─────────────────────────────
  User: "Calculate 15 + 25"
     │
     ↓

STEP 2: Agent Receives & Processes
──────────────────────────────────────
  ┌─────────────────────────┐
  │ Input Processors Run    │
  │ - Add system prompt     │
  │ - Register tools        │
  │ - Format messages       │
  └─────────────────────────┘
     │
     ↓

STEP 3: Send to LLM with Tool Info
───────────────────────────────────────
  ┌──────────────────────────────────┐
  │ To OpenAI:                       │
  │ Messages: [                      │
  │   {role: "system", content: ...} │
  │   {role: "user", content: ...}   │
  │ ]                                │
  │ Tools: [                         │
  │   {name: "calculator",           │
  │    description: "...",           │
  │    parameters: {...}}            │
  │ ]                                │
  └──────────────────────────────────┘
     │
     ↓

STEP 4: LLM Decides to Use Tool
────────────────────────────────────
  ┌──────────────────────────────┐
  │ LLM Response:                │
  │ "I'll use the calculator"    │
  │ Tool: calculator             │
  │ Arguments: {a: 15, b: 25,    │
  │            op: "add"}        │
  └──────────────────────────────┘
     │
     ↓

STEP 5: Agent Executes Tool
────────────────────────────────
  ┌─────────────────────────┐
  │ Toolbox finds tool      │
  │ Validates parameters    │
  │ Calls: calculator(...)  │
  │ Result: 40              │
  └─────────────────────────┘
     │
     ↓

STEP 6: Send Result Back to LLM
────────────────────────────────────
  ┌──────────────────────────────┐
  │ To OpenAI:                   │
  │ Tool Result: {               │
  │   tool_call_id: "...",       │
  │   result: "40"               │
  │ }                            │
  └──────────────────────────────┘
     │
     ↓

STEP 7: LLM Formulates Response
────────────────────────────────────
  ┌──────────────────────────────┐
  │ LLM Response:                │
  │ "15 + 25 equals 40"          │
  └──────────────────────────────┘
     │
     ↓

STEP 8: Output Processors
──────────────────────────────
  ┌─────────────────────────┐
  │ - Format output         │
  │ - Add to message history│
  │ - Log interaction       │
  └─────────────────────────┘
     │
     ↓

STEP 9: Return to User
──────────────────────────
  User receives: "15 + 25 equals 40"
```

---

## 🧩 Component Breakdown

### 1. Agent
```
┌──────────────────────────────────────┐
│            AGENT                     │
├──────────────────────────────────────┤
│ Responsibilities:                    │
│ • Orchestrate the entire flow        │
│ • Manage input/output processors     │
│ • Coordinate platform calls          │
│ • Handle tool execution              │
│ • Maintain conversation context      │
├──────────────────────────────────────┤
│ Contains:                            │
│ • Platform connection                │
│ • Model configuration                │
│ • Input processors []                │
│ • Output processors []               │
│ • Logger                             │
└──────────────────────────────────────┘
```

### 2. Toolbox & Tools
```
┌───────────────────────────────────────────┐
│              TOOLBOX                      │
├───────────────────────────────────────────┤
│  ┌─────────────────────────────────────┐  │
│  │         Tool Registry               │  │
│  │  • Discovers tools                  │  │
│  │  • Generates JSON Schema            │  │
│  │  • Validates parameters             │  │
│  │  • Executes tool calls              │  │
│  └─────────────────────────────────────┘  │
│                    │                      │
│  ┌─────────────────┴─────────────────┐   │
│  │                                    │   │
│  ↓                ↓                  ↓   │
│ ┌────────┐   ┌────────┐   ┌──────────┐  │
│ │ Tool 1 │   │ Tool 2 │   │  Tool 3  │  │
│ └────────┘   └────────┘   └──────────┘  │
└───────────────────────────────────────────┘
```

### 3. Tool Definition
```
┌─────────────────────────────────────────┐
│           TOOL CLASS                    │
├─────────────────────────────────────────┤
│ #[AsTool('name', 'description')]        │
│ class MyTool                            │
│ {                                       │
│     /**                                 │
│      * @param string $param Description │
│      */                                 │
│     public function __invoke(...)       │
│     {                                   │
│         // Your logic                   │
│         return $result;                 │
│     }                                   │
│ }                                       │
├─────────────────────────────────────────┤
│ Becomes JSON Schema:                    │
│ {                                       │
│   "name": "name",                       │
│   "description": "description",         │
│   "parameters": {                       │
│     "type": "object",                   │
│     "properties": {...}                 │
│   }                                     │
│ }                                       │
└─────────────────────────────────────────┘
```

### 4. Message Flow
```
┌─────────────────────────────────────────┐
│          MESSAGE BAG                    │
├─────────────────────────────────────────┤
│ Contains conversation history:          │
│                                         │
│ [0] SystemMessage                       │
│     "You are a helpful assistant"       │
│                                         │
│ [1] UserMessage                         │
│     "What is 2+2?"                      │
│                                         │
│ [2] AssistantMessage                    │
│     "Let me calculate that..."          │
│     tool_calls: [calculator(2,2,"add")] │
│                                         │
│ [3] ToolMessage                         │
│     "Result: 4"                         │
│                                         │
│ [4] AssistantMessage                    │
│     "2+2 equals 4"                      │
│                                         │
│ [5] UserMessage                         │
│     "What about 3+3?"                   │
│                                         │
│ ... continues ...                       │
└─────────────────────────────────────────┘
```

---

## 🔀 Different Agent Patterns

### Pattern 1: Simple Agent (No Memory)
```
User Query → Agent → LLM → Response
           (No history saved)
```

### Pattern 2: Stateful Agent (With Memory)
```
User Query → Agent → LLM → Response
                ↓           ↓
              History ← ← ← ←
              (Saved for next call)
```

### Pattern 3: Agent with Tools
```
User Query → Agent → LLM → "Use Tool X"
                ↓           ↓
              Toolbox → Execute → Result
                ↓                    ↓
               LLM ← ← ← ← ← ← ← ← ← 
                ↓
             Response
```

### Pattern 4: RAG Agent
```
User Query → Agent → LLM → "Search knowledge"
                ↓           ↓
          Vector Store → Relevant Docs
                ↓             ↓
               LLM ← ← ← ← ← ←
          (with context)
                ↓
             Response
```

### Pattern 5: Multi-Agent System
```
User → Main Agent → Specialized Agent A → Tools A
                  ↓                         ↓
                  → Specialized Agent B → Tools B
                  ↓                         ↓
                  ← ← ← ← Aggregate ← ← ← ←
                  ↓
                Response
```

---

## 📦 Project Structure Map

```
/home/moeen/Documents/Stuff/Learning/projects/ai/
│
├── demo/                           ← Running Symfony app
│   ├── src/
│   │   ├── Blog/Chat.php          ← RAG agent example
│   │   ├── Wikipedia/Chat.php     ← Tool-using agent
│   │   └── Audio/Chat.php         ← Multi-modal agent
│   └── config/packages/ai.yaml    ← Agent configurations
│
├── examples/
│   ├── my-first-agent.php         ← YOUR START HERE! 🎯
│   ├── research-assistant-agent.php ← Advanced example
│   ├── toolbox/                   ← Tool examples
│   │   ├── clock.php
│   │   ├── weather-event.php
│   │   └── ...
│   └── anthropic/toolcall.php     ← Claude with tools
│
├── src/
│   ├── agent/                     ← Agent component source
│   │   ├── src/
│   │   │   ├── Agent.php          ← Main agent class
│   │   │   ├── Chat.php           ← Chat with memory
│   │   │   ├── Toolbox/           ← Tool system
│   │   │   │   ├── Toolbox.php
│   │   │   │   ├── AgentProcessor.php
│   │   │   │   └── Tool/          ← Built-in tools
│   │   │   └── ...
│   │   └── doc/index.rst          ← Full documentation
│   │
│   ├── platform/                  ← LLM integrations
│   └── store/                     ← Vector stores
│
├── LEARNING_AI_AGENTS.md          ← Complete guide 📚
├── QUICK_REFERENCE.md             ← Quick lookup 📋
└── AI_AGENT_ARCHITECTURE.md       ← This file 🏗️
```

---

## 🎯 Key Takeaways

1. **Agent = Orchestrator**
   - Doesn't do the thinking (LLM does)
   - Doesn't do the actions (Tools do)
   - Coordinates everything

2. **Tools = Agent's Hands**
   - Defined with `#[AsTool]`
   - Described in natural language
   - LLM decides when to use them

3. **Message Flow = Conversation**
   - Back and forth with LLM
   - Tools called when needed
   - History maintained in MessageBag

4. **Processors = Middleware**
   - Input: Prepare requests
   - Output: Process responses

5. **Platforms = LLM Providers**
   - Abstract away API differences
   - Consistent interface
   - Switch easily

---

## 🚀 Now You Understand

✅ How all components fit together  
✅ The request-response flow  
✅ Where tools fit in the architecture  
✅ How conversation history works  
✅ The role of each component  

**Ready to build your own agents! 🎉**

Refer to:
- `LEARNING_AI_AGENTS.md` for concepts
- `QUICK_REFERENCE.md` for code patterns
- `examples/my-first-agent.php` for practice
