# **Product Requirements Document (PRD)**

## **Financial API Marketplace & Data Connector Hub**

Personal Portfolio Project

FinTech + AI

Advanced Full-Stack

[Finech - Financial APIs Suite Website (Integration Page) by Robbi Darwis for Flow Forge on Dribbble](https://images.openai.com/static-rsc-4/wKD7u6gzgh7_1yI1LYEytQzCiMX-5jFf7-2NwS7A1_pfvirPFDtKYKyCVVtww4IdkuoiomNFOZddPm9Vj03q5XRojv5QTjpejZWIORiMEq3pgIk_IB6ni3oBgefIYbwq1eINtbcNM73ajwbeZLTE5tr9ayx9Wwhfjkcz8W2pPqI?purpose=inline)

[dribbble.com](https://dribbble.com/shots/26346446-Finech-Financial-APIs-Suite-Website-Integration-Page?utm_source=chatgpt.com)

**Project name:** Financial API Marketplace & Data Connector Hub

**Product category:** FinTech Infrastructure / Developer Platform / AI-powered API Integration Platform

**Primary objective:** Build a production-style FinTech platform that solves real problems developers and businesses face when integrating multiple financial data providers.

**Development approach:** 100% free and open-source resources wherever possible, with local development and self-hosting as the default.

**Portfolio objective:** Build the actual application, document the architecture and engineering decisions, and publish a detailed case study on your personal portfolio website. This is not intended to become a paid commercial SaaS product.

## **1. Executive Summary**

Financial API Marketplace & Data Connector Hub is a centralized platform that allows developers and businesses to connect, manage, discover, and interact with multiple financial data providers through a unified API infrastructure.

Today, financial data is distributed across multiple providers. Each provider has different:

- API structures and response formats.
- Authentication mechanisms.
- Rate limits and request restrictions.
- Documentation and integration procedures.
- Error responses and versioning strategies.
- Data formats and update frequencies.

For example, imagine a fintech company that wants to retrieve:

1. Bank account information.
2. Currency exchange rates.
3. Stock market prices.
4. Cryptocurrency prices.
5. Payment transaction information.
6. Company financial information.

Instead of integrating six different providers independently, the company can use this platform as a centralized integration layer.

The platform normalizes provider integrations into standardized APIs, provides a unified developer experience, and adds an AI-powered knowledge and integration assistant.

### **The core idea**

**Financial Data Providers**

Banking APIs

Market Data APIs

Currency APIs

Crypto APIs

Payment APIs

Business Data APIs

**Financial API Marketplace & Data Connector Hub**

Provider adapters · Authentication · Normalization · Caching · Rate limiting · Logs

**Unified REST APIs**

Developer integrations

**AI + RAG + MCP**

Intelligent integrations

## **2. Problem Statement**

The financial technology ecosystem has a significant integration problem.

Developers frequently spend more time understanding provider documentation, implementing authentication, handling inconsistent responses, and maintaining integrations than building the actual financial product.

### **Problems this platform solves**

| Problem                         | Proposed solution                           |
| ------------------------------- | ------------------------------------------- |
| Different API response formats  | Standardized response structure             |
| Multiple authentication systems | Centralized credential management           |
| Difficult API documentation     | AI-powered documentation assistant          |
| Provider downtime               | Health monitoring and fallback providers    |
| API rate limits                 | Centralized rate-limit management           |
| Difficult debugging             | Request logs and error analysis             |
| Repeated integration work       | Reusable provider connectors                |
| Manual API discovery            | Searchable API marketplace                  |
| AI tools cannot easily use APIs | MCP server for tool discovery and execution |

### **Example real-world scenario**

A developer wants to build a financial dashboard using two different exchange-rate providers.

Without this platform:

- Read both provider documentations.
- Implement two authentication systems.
- Handle different response structures.
- Write separate error-handling logic.
- Manage two different rate limits.

With this platform:

- Connect both providers.
- Select a preferred provider.
- Use one standardized endpoint.
- Receive normalized financial data.
- Monitor provider performance.

This is the central value proposition of the product.

## **3. Product Vision and Goals**

### **Vision**

Build a developer-first financial infrastructure platform that makes financial data integrations easier, standardized, observable, and accessible to traditional applications and AI agents.

### **Primary goals**

1. Build a functional API marketplace.
2. Create a reusable financial provider connector architecture.
3. Implement multi-user and multi-organization management.
4. Build a secure API key and credential management system.
5. Implement API request monitoring, caching, and rate limiting.
6. Develop a RAG-based financial API documentation assistant.
7. Develop an MCP server that exposes permitted platform capabilities to AI assistants.
8. Implement comprehensive database architecture and data relationships.
9. Demonstrate real-world software engineering practices.

### **Non-goals**

Since this is a personal portfolio project, the following are outside the initial scope:

- Real-money transactions.
- Holding or transferring customer funds.
- Becoming a regulated financial institution.
- Building a commercial subscription business.
- Purchasing expensive financial data subscriptions.
- Integrating paid banking infrastructure.
- Supporting every financial API provider.
- Handling real customer banking credentials.

**Important:** The project will simulate production-grade financial infrastructure where necessary, but clearly distinguish simulated functionality from real provider integrations.

## **4. Target Users and User Roles**

The platform should support multiple users and organizations. This is important because multi-tenancy, permissions, and data isolation are major learning objectives.

### **User types**

| Role               | Responsibilities                                                     |
| ------------------ | -------------------------------------------------------------------- |
| Platform Admin     | Manages the marketplace, providers, users and platform configuration |
| Organization Owner | Creates an organization, manages members and integrations            |
| Organization Admin | Manages API connections, keys, permissions and usage                 |
| Developer          | Creates API keys, explores documentation and integrates APIs         |
| Viewer             | Views logs, analytics and integration status without making changes  |

### **Multi-tenant architecture**

The platform must support:

- Multiple organizations.
- Multiple users per organization.
- Multiple API connections per organization.
- Multiple API keys per organization.
- Role-based access control (RBAC).
- Organization-specific API usage.
- Organization-specific request logs.
- Isolated credentials and configurations.

**Example:**

Organization A connects three financial providers. Organization B connects two different providers.

Neither organization should be able to view the other's credentials, logs, API usage, or integrations.

## **5. Functional Requirements**

The product will be divided into 12 major modules.

### **Module 1: Authentication and Organization Management**

Core MVP

Users should be able to register, authenticate, create organizations, invite team members, and manage permissions.

**Features**

- Email and password registration.
- Login and logout.
- Email verification (optional for local MVP).
- Forgot password.
- User profile management.
- Organization creation.
- Organization switching.
- Member invitations.
- Role assignment.
- Member removal.
- Organization settings.

**Business rules**

1. A user can belong to multiple organizations.
2. Every organization has at least one owner.
3. Only authorized roles can invite or remove members.
4. Organization resources must be isolated.
5. Removing a member must revoke their access immediately.

**Learning outcomes:** Authentication, session management, relational database design, RBAC, multi-tenancy, authorization middleware.

### **Module 2: Financial API Marketplace**

Core MVP

This is the main discovery area of the platform.

Users can explore available financial API providers, compare their capabilities, view documentation, and connect providers.

**Initial API categories**

| Category              | Example data                               |
| --------------------- | ------------------------------------------ |
| Banking               | Account and transaction data               |
| Currency Exchange     | Exchange rates and currency conversion     |
| Stock Market          | Stock prices and market information        |
| Cryptocurrency        | Crypto prices and market information       |
| Payments              | Payment status and transaction information |
| Business Intelligence | Company profiles and financial information |

**Marketplace features**

- Browse providers.
- Search providers.
- Filter by category.
- View provider details.
- View supported endpoints.
- View authentication requirements.
- View rate limits.
- View provider status.
- View documentation.
- Connect a provider.
- View integration examples.

**Provider listing example**

**Frankfurter**

Free API

Currency Exchange Data

Authentication

**No API key**

Data type

**Exchange rates**

**Supported operations**

- Latest exchange rates
- Historical rates
- Currency conversion
- Supported currencies

  Illustrative marketplace listing, not a live connection.

**Important architecture requirement:** Providers should not be hardcoded into individual API routes. Every provider must follow a reusable connector interface.

This will teach you how to build extensible systems where new integrations can be added without rewriting the core application.

### **Module 3: Provider Connection Management**

Core MVP

After discovering an API provider, users should be able to connect it to their organization.

**Features**

- Connect/disconnect providers.
- Configure provider credentials.
- Store API keys securely.
- Support API-key authentication.
- Support OAuth 2.0 architecture.
- Test provider connections.
- Display connection status.
- Store provider configurations.
- Refresh credentials where applicable.
- Track last successful connection.

**Connection lifecycle**

1. **Discover Provider**

   Select a financial data provider.
2. **Configure Authentication**

   Enter credentials or authorize access.
3. **Validate Connection**

   Make a test request to the provider.
4. **Save Connection**

   Encrypt and persist credentials.
5. **Activate Integration**

   Make supported endpoints available to the organization.

**Security requirements**

- Never store plaintext provider secrets.
- Encrypt credentials using authenticated encryption.
- Keep encryption keys outside the database.
- Never return full credentials to the frontend after saving.
- Mask secrets in the dashboard.
- Maintain an audit trail for credential changes.

### **Module 4: Unified API Gateway**

Core MVP

This is the most important technical module.

The API Gateway receives developer requests, identifies the organization, validates API keys, checks permissions and quotas, routes requests to the appropriate connector, normalizes the response, and returns the result.

**Example**

Different providers have different endpoints:

```
GET /provider-a/latest-rates
GET /provider-b/exchange/latest
```

Your platform provides one unified endpoint:

```
GET /api/v1/financial/exchange-rates?base=USD&symbols=INR,EUR
```

The application determines which provider to call based on the organization's configuration.

**Standardized response format**

```
{
  "success": true,
  "data": {
    "base": "USD",
    "rates": {
      "INR": 89.50,
      "EUR": 0.86
    }
  },
  "meta": {
    "provider": "frankfurter",
    "cached": false,
    "timestamp": "2026-12-01T10:00:00Z",
    "request_id": "req_123456"
  },
  "error": null
}
```

*The figures above are illustrative, not current exchange rates.*

**Gateway responsibilities**

1. Validate API keys.
2. Identify organization and project.
3. Check endpoint permissions.
4. Check rate limits and quotas.
5. Select the provider.
6. Execute the provider connector.
7. Normalize responses.
8. Handle provider errors.
9. Cache eligible responses.
10. Record request metrics.
11. Return a standardized response.

**Error normalization**

For example, a provider may return HTTP 429 while another returns a custom rate-limit error.

Your gateway should translate these into a consistent error format.

```
{
  "success": false,
  "data": null,
  "error": {
    "code": "PROVIDER_RATE_LIMITED",
    "message": "The selected provider rate limit has been exceeded.",
    "provider": "provider_a"
  }
}
```

**Learning outcomes:** API gateway architecture, adapter pattern, middleware, HTTP clients, request validation, response transformation, error handling, API versioning.

### **Module 5: API Key and Developer Management**

Core MVP

Developers need API keys to access the platform programmatically.

**Features**

- Generate API keys.
- Name API keys.
- Set permissions.
- Set expiration dates.
- Revoke API keys.
- Regenerate keys.
- View last-used time.
- View request usage.
- Restrict access to selected endpoints.

**Example API key format**

```
fm_live_xxxxxxxxxxxxxxxxxxxxx
fm_test_xxxxxxxxxxxxxxxxxxxxx
```

The application should display the complete key only once when generated and store only its secure hash for future verification.

Support separate test and live environments. In this portfolio project, live means production-mode configuration, not permission to transact real money.

### **Module 6: API Usage, Analytics and Monitoring**

Core MVP

Developers should understand how their integrations are performing.

**Dashboard metrics**

- Total API requests.
- Successful requests.
- Failed requests.
- Average response time.
- Error percentage.
- Requests by provider.
- Requests by endpoint.
- Cache hit ratio.
- Daily usage.
- Rate-limit violations.

**Request logs**

Every API request should have:

- Request ID.
- Organization ID.
- API key ID.
- Provider ID.
- Endpoint.
- HTTP method.
- Response status.
- Response duration.
- Timestamp.
- Error code, if applicable.
- Cache status.

Never log API secrets, access tokens, passwords, or unnecessary sensitive financial information.

**Monitoring features**

- Provider availability checks.
- Provider response-time tracking.
- Failed request monitoring.
- Provider status dashboard.
- Historical provider performance.
- Configurable alerts.

### **Module 7: Rate Limiting, Caching and Usage Metering**

Core MVP

This module will give you practical experience with Redis.

**Rate limiting**

Different organizations and API keys should have different request limits.

Example:

| Plan       | Requests per minute |
| ---------- | ------------------- |
| Developer  | 60                  |
| Advanced   | 120                 |
| Enterprise | 300                 |

These are simulated platform plans, not commercial subscriptions.

Implement:

- Per-API-key rate limits.
- Per-organization rate limits.
- Endpoint-specific limits.
- Provider-specific limits.
- Rate-limit reset windows.
- HTTP 429 responses.
- Usage counters.

**Caching**

Financial data can be cached according to its type and freshness requirements.

Example:

| Data type             | Illustrative cache TTL |
| --------------------- | ---------------------- |
| Currency rates        | 5 minutes              |
| Cryptocurrency prices | 30 seconds             |
| Company information   | 1 hour                 |
| Historical data       | 24 hours               |

The TTL must be configurable, and the platform must communicate when data was retrieved and when it was cached.

**Usage metering**

Track usage per organization and API key.

This teaches you:

- Redis counters.
- Distributed rate limiting.
- Sliding-window algorithms.
- TTL management.
- Usage aggregation.
- Database versus cache responsibilities.

### **Module 8: Webhooks and Background Jobs**

Phase 2

Developers should be able to subscribe to events and receive notifications.

**Supported events**

- Provider connected.
- Provider disconnected.
- Provider authentication failed.
- Provider unavailable.
- API usage threshold reached.
- Rate limit exceeded.
- Integration configuration changed.

**Webhook functionality**

- Register webhook URLs.
- Select event types.
- Generate webhook signing secrets.
- Sign webhook payloads.
- Retry failed deliveries.
- View delivery history.
- Test webhook delivery.

**Background jobs**

Use Redis-backed workers to process:

- Provider health checks.
- Webhook delivery.
- Usage aggregation.
- Documentation ingestion.
- Provider metadata synchronization.
- Scheduled reports.

Use retries, exponential backoff, dead-letter handling and idempotency to make jobs reliable.

### **Module 9: AI-powered Documentation Assistant (RAG)**

Major Learning Objective

This is one of the most important differentiators of the project.

The AI assistant should understand the documentation of connected financial providers and help developers integrate them.

Do not build this as a generic chatbot.

Build it as a retrieval-augmented developer assistant grounded in the provider documentation, API specifications, integration examples, and platform knowledge.

**Problems it solves**

- Developers cannot find the correct endpoint.
- Documentation is spread across different providers.
- Developers misunderstand authentication requirements.
- Error messages are difficult to understand.
- Integration examples are missing or incomplete.

**Features**

1. Ask questions about provider documentation.
2. Search endpoints using natural language.
3. Explain authentication requirements.
4. Explain request parameters.
5. Generate integration code.
6. Explain API errors.
7. Compare provider capabilities.
8. Recommend suitable providers.
9. Show documentation sources for answers.

**Example questions**

- How can I retrieve historical USD to INR rates?
- Which providers support historical exchange rates?
- What authentication method does this provider use?
- Why am I getting a 429 response?
- Generate a Next.js integration example for this endpoint.
- Compare the supported features of two currency providers.

**RAG architecture**

**Provider Documentation**

HTML · Markdown · OpenAPI JSON · PDF

**Document Ingestion Pipeline**

Extract · Clean · Chunk · Metadata

**Embedding Generation**

Local embedding model

**PostgreSQL + pgvector**

Store document chunks and embeddings

**Retriever**

Semantic search + metadata filtering

**LLM + Context**

Generate grounded answers with citations

**Important RAG requirements**

- Chunk documents using a configurable strategy.
- Preserve provider and endpoint metadata.
- Store source URL and document version.
- Support semantic retrieval.
- Support metadata filtering.
- Return source references with answers.
- Handle questions with insufficient context.
- Prevent one organization's private documents from leaking to another.
- Evaluate retrieval quality using a predefined question-answer dataset.

**Learning outcomes:** Embeddings, vector databases, chunking, retrieval, similarity search, prompt engineering, context management, hallucination reduction, RAG evaluation.

### **Module 10: MCP Server and AI Agent Integration**

Major Learning Objective

MCP (Model Context Protocol) allows AI assistants to discover and interact with platform capabilities through a standardized interface.

The platform should expose an MCP server that provides controlled access to the API marketplace and connected financial data.

**Proposed MCP tools**

| Tool                       | Purpose                                |
| -------------------------- | -------------------------------------- |
| `search_providers`         | Discover available financial providers |
| `get_provider_details`     | Retrieve provider information          |
| `list_provider_endpoints`  | Discover supported endpoints           |
| `search_api_documentation` | Search documentation using RAG         |
| `get_exchange_rates`       | Retrieve normalized exchange rates     |
| `get_crypto_prices`        | Retrieve cryptocurrency prices         |
| `get_api_usage`            | Retrieve authorized usage metrics      |
| `get_provider_status`      | Check provider health                  |

**Example AI agent interaction**

User asks:

"Compare USD to INR exchange rates from the available providers."

The AI assistant:

1. Calls `search_providers`.
2. Finds providers supporting exchange rates.
3. Calls `get_exchange_rates` for each permitted provider.
4. Receives normalized responses.
5. Compares the values.
6. Explains the results with provider and timestamp information.

**MCP security requirements**

- Authenticate MCP clients.
- Enforce organization-level permissions.
- Validate tool arguments.
- Restrict access to permitted providers.
- Never expose stored provider credentials.
- Audit MCP tool invocations.
- Apply rate limits to MCP requests.
- Separate read-only tools from tools that modify configurations.

Start with read-only MCP tools. Later, you can add controlled tools for connecting providers and managing integrations, with explicit user authorization.

**Learning outcomes:** MCP server development, tool schemas, JSON-RPC, agent tool calling, authentication, authorization, tool execution and AI application architecture.

### **Module 11: Provider Health and Failover Management**

Phase 2

A provider might become unavailable, slow, or return invalid data.

The platform should monitor this and help developers maintain reliable integrations.

**Features**

- Scheduled health checks.
- Response-time monitoring.
- Availability history.
- Failure-rate tracking.
- Provider status indicators.
- Configurable primary and secondary providers.
- Automatic failover for eligible requests.
- Recovery monitoring.

**Example**

Organization A configures:

- Primary provider: Provider A.
- Secondary provider: Provider B.

If Provider A fails, the platform may attempt Provider B.

However, failover must only occur when the providers have compatible semantics, data freshness, and authorization. Do not silently substitute financial data that is not equivalent.

### **Module 12: Developer Documentation and API Playground**

Phase 2

The platform should make integration testing possible without requiring developers to write code immediately.

**Features**

- API reference.
- Interactive API playground.
- Endpoint explorer.
- Request parameter editor.
- Header editor.
- Response viewer.
- Code snippet generation.
- Copy as cURL.
- Copy as JavaScript/TypeScript.
- Request history.

This is especially valuable for demonstrating the unified API gateway in your portfolio.

## **6. Recommended Technology Stack**

The stack should be modern, production-oriented, and usable without paid services.

### **Frontend and backend**

| Technology           | Purpose                       |
| -------------------- | ----------------------------- |
| Next.js (App Router) | Main application and frontend |
| TypeScript           | Type safety                   |
| React                | UI components                 |
| Tailwind CSS         | Styling                       |
| shadcn/ui            | UI component system           |
| TanStack Query       | Client-side server state      |
| React Hook Form      | Forms                         |
| Zod                  | Request and schema validation |
| Recharts             | Analytics dashboards          |

Next.js Route Handlers can expose HTTP endpoints and perform backend operations, making them suitable for the dashboard and initial API layer. Keep the public gateway and background workers logically separated from UI code.&#x20;

[image](https://www.google.com/s2/favicons?domain=https://nextjs.org\&sz=32)

Next.js+1



### **Backend and infrastructure**

| Technology             | Purpose                        |
| ---------------------- | ------------------------------ |
| Next.js Route Handlers | Application API                |
| Node.js                | Backend runtime                |
| PostgreSQL             | Primary relational database    |
| Prisma ORM             | Database access and migrations |
| pgvector               | Vector embeddings for RAG      |
| Redis                  | Caching, counters and queues   |
| BullMQ                 | Background job processing      |
| REST API               | Public unified API             |
| MCP SDK                | MCP server implementation      |
| OpenAPI                | API documentation              |

### **AI and RAG**

| Technology            | Purpose                                 |
| --------------------- | --------------------------------------- |
| Ollama                | Run local language and embedding models |
| LangChain.js          | Optional RAG orchestration              |
| pgvector              | Vector storage                          |
| Local embedding model | Generate embeddings                     |
| MCP SDK               | AI agent integration                    |

I recommend learning the underlying RAG pipeline yourself before relying heavily on LangChain. You will understand more by implementing document extraction, chunking, embedding, retrieval and context construction.

### **Development and testing**

| Technology      | Purpose              |
| --------------- | -------------------- |
| Docker          | Containerization     |
| Docker Compose  | Local infrastructure |
| Git and GitHub  | Version control      |
| Postman / Bruno | API testing          |
| Vitest          | Unit testing         |
| Playwright      | End-to-end testing   |
| ESLint          | Code quality         |
| GitHub Actions  | CI automation        |

### **Proposed architecture**

**Client Applications**

Dashboard · Developer Portal · AI Assistant · MCP Clients

**Next.js Application**

Authentication · Organizations · Marketplace · Dashboard

**API Gateway**

REST · Auth · Routing · Normalization

**AI Services**

RAG · Embeddings · MCP

**PostgreSQL**

Application data + pgvector

**Redis**

Cache + queues + limits

**Background Workers**

BullMQ · Provider checks · Webhooks · RAG ingestion

**External Financial Providers**

Free public APIs · Sandbox APIs · Mock providers

**Important design decision:** You do not need microservices initially. Build a modular monolith with clear domain boundaries, a separate worker process, and a separately executable MCP server. This gives you realistic architecture without unnecessary infrastructure complexity.

## **7. Database Design**

Database architecture is one of the most important learning goals of this project.

You should design this application with proper relational modeling, foreign keys, indexes, constraints, transactions, and organization-level isolation.

### **Core database entities**

| Table                  | Purpose                                 |
| ---------------------- | --------------------------------------- |
| users                  | Registered users                        |
| organizations          | Organization information                |
| organization_members   | User-to-organization relationships      |
| roles                  | Available roles                         |
| permissions            | Available permissions                   |
| role_permissions       | Role-permission relationships           |
| invitations            | Organization invitations                |
| providers              | Financial provider registry             |
| provider_categories    | Provider categories                     |
| provider_endpoints     | Supported provider endpoints            |
| provider_credentials   | Encrypted provider credentials          |
| provider_connections   | Organization-provider connections       |
| api_keys               | Developer API keys                      |
| api_key_permissions    | API key endpoint permissions            |
| projects               | Developer projects                      |
| api_requests           | API request history                     |
| usage_records          | API usage metering                      |
| provider_health_checks | Provider health history                 |
| webhooks               | Webhook configurations                  |
| webhook_deliveries     | Webhook delivery attempts               |
| documentation_sources  | Documentation sources                   |
| documentation_chunks   | Chunked documentation                   |
| document_embeddings    | Vector embeddings                       |
| ai_conversations       | AI conversation sessions                |
| ai_messages            | Conversation messages                   |
| mcp_tool_logs          | MCP tool invocation history             |
| audit_logs             | Security and configuration audit events |

### **Important database relationships**

\#chatgpt-mermaid-\_r_l9\_{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;fill:rgb(13, 13, 13);}@keyframes edge-animation-frame{from{stroke-dashoffset:0;}}@keyframes dash{to{stroke-dashoffset:0;}}#chatgpt-mermaid-\_r_l9\_ .edge-animation-slow{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 50s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_l9\_ .edge-animation-fast{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 20s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_l9\_ .error-icon{fill:rgb(243, 243, 243);}#chatgpt-mermaid-\_r_l9\_ .error-text{fill:rgb(13, 13, 13);stroke:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_l9\_ .edge-thickness-normal{stroke-width:1px;}#chatgpt-mermaid-\_r_l9\_ .edge-thickness-thick{stroke-width:3.5px;}#chatgpt-mermaid-\_r_l9\_ .edge-pattern-solid{stroke-dasharray:0;}#chatgpt-mermaid-\_r_l9\_ .edge-thickness-invisible{stroke-width:0;fill:none;}#chatgpt-mermaid-\_r_l9\_ .edge-pattern-dashed{stroke-dasharray:3;}#chatgpt-mermaid-\_r_l9\_ .edge-pattern-dotted{stroke-dasharray:2;}#chatgpt-mermaid-\_r_l9\_ .marker{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_l9\_ .marker.cross{stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_l9\_ svg{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;}#chatgpt-mermaid-\_r_l9\_ p{margin:0;}#chatgpt-mermaid-\_r_l9\_ .entityBox{fill:rgb(222, 234, 251);stroke:rgb(83, 154, 248);}#chatgpt-mermaid-\_r_l9\_ .relationshipLabelBox{fill:rgb(243, 243, 243);opacity:0.7;background-color:rgb(243, 243, 243);}#chatgpt-mermaid-\_r_l9\_ .relationshipLabelBox rect{opacity:0.5;}#chatgpt-mermaid-\_r_l9\_ .labelBkg{background-color:rgba(243, 243, 243, 0.5);}#chatgpt-mermaid-\_r_l9\_ .edgeLabel{background-color:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_l9\_ .edgeLabel .label rect{fill:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_l9\_ .edgeLabel .label text{fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_l9\_ .edgeLabel .label{fill:rgb(83, 154, 248);font-size:14px;}#chatgpt-mermaid-\_r_l9\_ .label{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_l9\_ .edge-pattern-dashed{stroke-dasharray:8,8;}#chatgpt-mermaid-\_r_l9\_ .node rect,#chatgpt-mermaid-\_r_l9\_ .node circle,#chatgpt-mermaid-\_r_l9\_ .node ellipse,#chatgpt-mermaid-\_r_l9\_ .node polygon{fill:rgb(222, 234, 251);stroke:rgb(83, 154, 248);stroke-width:1px;}#chatgpt-mermaid-\_r_l9\_ .relationshipLine{stroke:rgb(143, 143, 143);stroke-width:1px;fill:none;}#chatgpt-mermaid-\_r_l9\_ .marker{fill:none!important;stroke:rgb(143, 143, 143)!important;stroke-width:1;}#chatgpt-mermaid-\_r_l9\_ [data-look=neo].labelBkg{background-color:rgba(243, 243, 243, 0.5);}#chatgpt-mermaid-\_r_l9\_ .node .neo-node{stroke:rgb(83, 154, 248);}#chatgpt-mermaid-\_r_l9\_ [data-look="neo"].node rect,#chatgpt-mermaid-\_r_l9\_ [data-look="neo"].cluster rect,#chatgpt-mermaid-\_r_l9\_ [data-look="neo"].node polygon{stroke:url(#chatgpt-mermaid-\_r_l9\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_l9\_ [data-look="neo"].swimlane.cluster rect{filter:none;}#chatgpt-mermaid-\_r_l9\_ [data-look="neo"].node path{stroke:url(#chatgpt-mermaid-\_r_l9\_-gradient);stroke-width:1px;}#chatgpt-mermaid-\_r_l9\_ [data-look="neo"].node .outer-path{filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_l9\_ [data-look="neo"].node .neo-line path{stroke:rgb(83, 154, 248);filter:none;}#chatgpt-mermaid-\_r_l9\_ [data-look="neo"].node circle{stroke:url(#chatgpt-mermaid-\_r_l9\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_l9\_ [data-look="neo"].node circle .state-start{fill:#000000;}#chatgpt-mermaid-\_r_l9\_ [data-look="neo"].icon-shape .icon{fill:url(#chatgpt-mermaid-\_r_l9\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_l9\_ [data-look="neo"].icon-shape .icon-neo path{stroke:url(#chatgpt-mermaid-\_r_l9\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_l9\_ :root{--mermaid-font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";}USERSORGANIZATION_MEMBERSORGANIZATIONSPROJECTSPROVIDER_CONNECTIONSPROVIDERSPROVIDER_ENDPOINTSPROVIDER_CREDENTIALSAPI_KEYSAPI_REQUESTSUSAGE_RECORDSPROVIDER_HEALTH_CHECKSWEBHOOKSWEBHOOK_DELIVERIESDOCUMENTATION_SOURCESDOCUMENTATION_CHUNKSDOCUMENT_EMBEDDINGSAI_CONVERSATIONSAI_MESSAGESjoinscontainsownsconfiguressupportsexposesusesownsgeneratestrackshandlesmonitored_byregisterssendsdocumentscontainsrepresentsstartscontains

### **Database engineering requirements**

Do not just create tables. Implement these database concepts during development:

1. One-to-many relationships.
2. Many-to-many relationships.
3. Composite unique constraints.
4. Foreign key constraints.
5. Database indexes.
6. Transactions.
7. Soft deletes where appropriate.
8. Pagination.
9. Query optimization.
10. Database migrations.
11. Seeders and realistic sample data.
12. Audit trails.
13. Tenant isolation.
14. JSONB for flexible provider configurations.
15. Vector indexing for semantic search.

**Advanced database exercise:** Design organization-level isolation using both application-level authorization and PostgreSQL Row-Level Security for selected tenant-owned tables. Test that an organization cannot read another organization's records, even through a faulty query path.

## **8. External Financial Data Providers**

Since you want to use only free resources, the initial platform should rely on public APIs, free-tier APIs where available, and self-created mock providers.

Do not make the product dependent on expensive commercial financial APIs.

### **Initial integration plan**

| Provider / source | Category | Initial use                           |
| ----------------- | -------- | ------------------------------------- |
| Frankfurter       | Currency | Live and historical exchange rates    |
| CoinGecko         | Crypto   | Cryptocurrency prices                 |
| Mock Banking API  | Banking  | Accounts and transactions             |
| Mock Payment API  | Payments | Transaction status and payment events |
| Mock Stock API    | Stocks   | Quotes and historical market data     |

The mock providers are an intentional part of the project, not a shortcut. They allow you to implement authentication, pagination, failures, rate limits, webhooks, and response normalization without paid subscriptions or real customer data.

For each external provider, check its current API terms, attribution rules, data freshness, and free-tier restrictions before integration.

### **Connector architecture**

Every provider should implement a common interface.

For example:

```
interface FinancialProvider {
  getMetadata(): ProviderMetadata;

  testConnection(
    credentials: ProviderCredentials
  ): Promise<ConnectionResult>;

  execute(
    endpoint: string,
    params: Record<string, unknown>,
    credentials: ProviderCredentials
  ): Promise<ProviderResponse>;
}
```

You can then implement:

```
providers/
  base/
    provider.interface.ts

  currency/
    frankfurter.provider.ts

  crypto/
    coingecko.provider.ts

  banking/
    mock-banking.provider.ts

  payments/
    mock-payment.provider.ts
```

This is where you will learn the Adapter Pattern, Strategy Pattern, dependency injection and extensible provider architecture.

## **9. Main Application Pages**

The product needs two primary experiences: the main organization dashboard and the public developer experience.

### **Organization dashboard**

| Page              | Main functionality                     |
| ----------------- | -------------------------------------- |
| Overview          | API metrics, usage and provider health |
| Marketplace       | Discover financial providers           |
| My Connections    | Manage connected providers             |
| API Keys          | Generate and revoke keys               |
| Projects          | Manage developer projects              |
| API Logs          | Inspect requests and errors            |
| Usage & Analytics | Request statistics and trends          |
| Webhooks          | Manage webhook subscriptions           |
| Team Management   | Members, roles and invitations         |
| Settings          | Organization and security settings     |

### **Developer portal**

| Page              | Main functionality                 |
| ----------------- | ---------------------------------- |
| API Documentation | Unified API reference              |
| API Playground    | Test endpoints                     |
| Endpoint Explorer | Explore available operations       |
| Code Examples     | Generate integration snippets      |
| API Changelog     | Track endpoint versions            |
| API Status        | Provider health and service status |

### **AI features**

- AI Documentation Assistant.
- Provider Comparison Assistant.
- API Error Explainer.
- Integration Code Generator.
- MCP Server Connection Guide.

### **Admin panel**

- Provider management.
- Endpoint management.
- Documentation management.
- User management.
- Organization management.
- Provider health monitoring.
- Platform-wide usage statistics.
- Audit logs.

## **10. Security and Data Protection Requirements**

Because this is a financial infrastructure project, security must be treated as a core product requirement, even when using mock financial data.

### **Authentication and authorization**

- Secure password hashing.
- Session expiration and renewal.
- Role-based access control.
- Organization-level access checks.
- API key authentication.
- API key revocation.
- Permission checks for MCP tools.

### **Credential security**

- Encrypt provider credentials at rest.
- Use environment variables for encryption keys.
- Mask sensitive values.
- Never expose secrets through API responses.
- Redact sensitive headers from logs.
- Implement key rotation architecture.

### **API security**

- Request validation with Zod.
- Rate limiting with Redis.
- Request size restrictions.
- CORS configuration.
- Secure HTTP headers.
- Input sanitization.
- Protection against SQL injection.
- Audit logging.
- Idempotency for operations that modify state.

### **AI security**

- Treat provider documentation as untrusted input.
- Prevent prompt injection from retrieved documents.
- Restrict AI tools to authorized operations.
- Do not allow the LLM to directly execute arbitrary SQL.
- Validate tool arguments.
- Enforce tenant isolation during RAG retrieval.
- Never expose credentials in AI context.

### **Financial data integrity**

Every financial data response should have:

- Source provider.
- Retrieval timestamp.
- Data timestamp, where available.
- Currency and unit.
- Data freshness information.
- Source provenance.

For example, the platform must distinguish a cached exchange rate from a newly retrieved exchange rate.

## **11. Main User Workflows**

These workflows should be implemented and demonstrated in the final application.

### **Workflow A: Developer connects a financial provider**

\#chatgpt-mermaid-\_r_lj\_{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;fill:rgb(13, 13, 13);}@keyframes edge-animation-frame{from{stroke-dashoffset:0;}}@keyframes dash{to{stroke-dashoffset:0;}}#chatgpt-mermaid-\_r_lj\_ .edge-animation-slow{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 50s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_lj\_ .edge-animation-fast{stroke-dasharray:9,5!important;stroke-dashoffset:900;animation:dash 20s linear infinite;stroke-linecap:round;}#chatgpt-mermaid-\_r_lj\_ .error-icon{fill:rgb(243, 243, 243);}#chatgpt-mermaid-\_r_lj\_ .error-text{fill:rgb(13, 13, 13);stroke:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_lj\_ .edge-thickness-normal{stroke-width:1px;}#chatgpt-mermaid-\_r_lj\_ .edge-thickness-thick{stroke-width:3.5px;}#chatgpt-mermaid-\_r_lj\_ .edge-pattern-solid{stroke-dasharray:0;}#chatgpt-mermaid-\_r_lj\_ .edge-thickness-invisible{stroke-width:0;fill:none;}#chatgpt-mermaid-\_r_lj\_ .edge-pattern-dashed{stroke-dasharray:3;}#chatgpt-mermaid-\_r_lj\_ .edge-pattern-dotted{stroke-dasharray:2;}#chatgpt-mermaid-\_r_lj\_ .marker{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_lj\_ .marker.cross{stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_lj\_ svg{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:16px;}#chatgpt-mermaid-\_r_lj\_ p{margin:0;}#chatgpt-mermaid-\_r_lj\_ .label{font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_lj\_ .cluster-label text{fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_lj\_ .cluster-label span{color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_lj\_ .cluster-label span p{background-color:transparent;}#chatgpt-mermaid-\_r_lj\_ .label text,#chatgpt-mermaid-\_r_lj\_ span{fill:rgb(13, 13, 13);color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_lj\_ .node rect,#chatgpt-mermaid-\_r_lj\_ .node circle,#chatgpt-mermaid-\_r_lj\_ .node ellipse,#chatgpt-mermaid-\_r_lj\_ .node polygon,#chatgpt-mermaid-\_r_lj\_ .node path{fill:rgb(222, 234, 251);stroke:rgb(83, 154, 248);stroke-width:1px;}#chatgpt-mermaid-\_r_lj\_ .rough-node .label text,#chatgpt-mermaid-\_r_lj\_ .node .label text,#chatgpt-mermaid-\_r_lj\_ .image-shape .label,#chatgpt-mermaid-\_r_lj\_ .icon-shape .label{text-anchor:middle;}#chatgpt-mermaid-\_r_lj\_ .node .katex path{fill:#000;stroke:#000;stroke-width:1px;}#chatgpt-mermaid-\_r_lj\_ .rough-node .label,#chatgpt-mermaid-\_r_lj\_ .node .label,#chatgpt-mermaid-\_r_lj\_ .image-shape .label,#chatgpt-mermaid-\_r_lj\_ .icon-shape .label{text-align:center;}#chatgpt-mermaid-\_r_lj\_ .node.clickable{cursor:pointer;}#chatgpt-mermaid-\_r_lj\_ .root .anchor path{fill:rgb(143, 143, 143)!important;stroke-width:0;stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_lj\_ .arrowheadPath{fill:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_lj\_ .edgePath .path{stroke:rgb(143, 143, 143);stroke-width:1px;}#chatgpt-mermaid-\_r_lj\_ .flowchart-link{stroke:rgb(143, 143, 143);fill:none;}#chatgpt-mermaid-\_r_lj\_ .edgeLabel{background-color:rgb(252, 252, 252);text-align:center;}#chatgpt-mermaid-\_r_lj\_ .edgeLabel p{background-color:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_lj\_ .edgeLabel rect{opacity:0.5;background-color:rgb(252, 252, 252);fill:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_lj\_ .labelBkg{background-color:rgba(252, 252, 252, 0.5);}#chatgpt-mermaid-\_r_lj\_ .cluster rect{fill:rgb(243, 243, 243);stroke:rgba(0, 0, 0, 0.1);stroke-width:1px;}#chatgpt-mermaid-\_r_lj\_ .cluster text{fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_lj\_ .cluster span{color:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_lj\_ div.mermaidTooltip{position:absolute;text-align:center;max-width:200px;padding:2px;font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";font-size:12px;background:rgb(243, 243, 243);border:1px solid rgba(0, 0, 0, 0.1);border-radius:2px;pointer-events:none;z-index:100;}#chatgpt-mermaid-\_r_lj\_ .flowchartTitleText{text-anchor:middle;font-size:18px;fill:rgb(13, 13, 13);}#chatgpt-mermaid-\_r_lj\_ rect.text{fill:none;stroke-width:0;}#chatgpt-mermaid-\_r_lj\_ .icon-shape,#chatgpt-mermaid-\_r_lj\_ .image-shape{background-color:rgb(252, 252, 252);text-align:center;}#chatgpt-mermaid-\_r_lj\_ .icon-shape p,#chatgpt-mermaid-\_r_lj\_ .image-shape p{background-color:rgb(252, 252, 252);padding:2px;}#chatgpt-mermaid-\_r_lj\_ .icon-shape .label rect,#chatgpt-mermaid-\_r_lj\_ .image-shape .label rect{opacity:0.5;background-color:rgb(252, 252, 252);fill:rgb(252, 252, 252);}#chatgpt-mermaid-\_r_lj\_ .label-icon{display:inline-block;height:1em;overflow:visible;vertical-align:-0.125em;}#chatgpt-mermaid-\_r_lj\_ .node .label-icon path{fill:currentColor;stroke:revert;stroke-width:revert;}#chatgpt-mermaid-\_r_lj\_ .node .neo-node{stroke:rgb(83, 154, 248);}#chatgpt-mermaid-\_r_lj\_ [data-look="neo"].node rect,#chatgpt-mermaid-\_r_lj\_ [data-look="neo"].cluster rect,#chatgpt-mermaid-\_r_lj\_ [data-look="neo"].node polygon{stroke:url(#chatgpt-mermaid-\_r_lj\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_lj\_ [data-look="neo"].swimlane.cluster rect{filter:none;}#chatgpt-mermaid-\_r_lj\_ [data-look="neo"].node path{stroke:url(#chatgpt-mermaid-\_r_lj\_-gradient);stroke-width:1px;}#chatgpt-mermaid-\_r_lj\_ [data-look="neo"].node .outer-path{filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_lj\_ [data-look="neo"].node .neo-line path{stroke:rgb(83, 154, 248);filter:none;}#chatgpt-mermaid-\_r_lj\_ [data-look="neo"].node circle{stroke:url(#chatgpt-mermaid-\_r_lj\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_lj\_ [data-look="neo"].node circle .state-start{fill:#000000;}#chatgpt-mermaid-\_r_lj\_ [data-look="neo"].icon-shape .icon{fill:url(#chatgpt-mermaid-\_r_lj\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_lj\_ [data-look="neo"].icon-shape .icon-neo path{stroke:url(#chatgpt-mermaid-\_r_lj\_-gradient);filter:drop-shadow( 1px 2px 2px rgba(185,185,185,1));}#chatgpt-mermaid-\_r_lj\_ .node text{font-size:14px;font-weight:600;letter-spacing:normal;fill:rgb(0, 79, 153);}#chatgpt-mermaid-\_r_lj\_ .edgeLabels text{font-size:13px;font-weight:600;letter-spacing:-0.08px;fill:rgb(0, 79, 153);}#chatgpt-mermaid-\_r_lj\_ .node tspan[font-weight="normal"],#chatgpt-mermaid-\_r_lj\_ .edgeLabels tspan[font-weight="normal"]{font-weight:600;}#chatgpt-mermaid-\_r_lj\_ .edgeLabel .label rect{opacity:1;rx:13px;ry:13px;fill:rgb(245, 250, 255);stroke:rgb(206, 219, 229);stroke-width:1px;}#chatgpt-mermaid-\_r_lj\_ .node rect,#chatgpt-mermaid-\_r_lj\_ .node circle,#chatgpt-mermaid-\_r_lj\_ .node ellipse,#chatgpt-mermaid-\_r_lj\_ .node polygon,#chatgpt-mermaid-\_r_lj\_ .node path{fill:rgb(229, 243, 255);stroke:rgba(0, 0, 0, 0.1);stroke-width:1px;}#chatgpt-mermaid-\_r_lj\_ .node rect{rx:16px;ry:16px;}#chatgpt-mermaid-\_r_lj\_ .mermaid-decision .label-container{fill:rgb(245, 250, 255);stroke:rgb(206, 219, 229);stroke-dasharray:2,2;}#chatgpt-mermaid-\_r_lj\_ .edgePaths .flowchart-link{stroke:rgb(143, 143, 143);stroke-width:1px;stroke-linecap:round;stroke-linejoin:round;}#chatgpt-mermaid-\_r_lj\_ .marker{fill:rgb(143, 143, 143);stroke:rgb(143, 143, 143);}#chatgpt-mermaid-\_r_lj\_ :root{--mermaid-font-family:-apple-system-body,ui-sans-serif,-apple-system,system-ui,"Segoe UI",Helvetica,"Apple Color Emoji",Arial,sans-serif,"Segoe UI Emoji","Segoe UI Symbol";}User registersCreates organizationOpens marketplaceSelects providerConfigures credentialsTests connectionConnection successful?Save connectionShow connection errorProvider activatedCreate API keyCall unified endpointView API logsYesNo

### **Workflow B: Developer uses the unified API**

1. Developer generates an API key.
2. Developer opens API documentation.
3. Developer copies the endpoint.
4. Developer sends a request using cURL or JavaScript.
5. Gateway validates the API key.
6. Gateway checks permissions and rate limits.
7. Connector fetches financial data.
8. Gateway normalizes the response.
9. Redis caches eligible results.
10. Request usage and logs are recorded.
11. Developer receives the standardized response.

### **Workflow C: Developer uses the RAG assistant**

1. Developer opens the AI assistant.
2. Asks a provider-related question.
3. RAG searches relevant documentation chunks.
4. Relevant context is retrieved from PostgreSQL.
5. The LLM generates an answer.
6. The answer includes documentation references.
7. Developer can ask follow-up questions.

### **Workflow D: AI agent uses MCP**

1. User connects an MCP-compatible client.
2. Client authenticates with the MCP server.
3. Client discovers available tools.
4. User requests financial information.
5. The agent calls the appropriate MCP tool.
6. The MCP server checks permissions.
7. The tool accesses the unified API layer.
8. The agent receives normalized data.
9. The agent explains the result.

## **12. Non-Functional Requirements**

| Area              | Requirement                                                           |
| ----------------- | --------------------------------------------------------------------- |
| Performance       | Cache frequently requested eligible data                              |
| Scalability       | Support adding new provider connectors without changing gateway logic |
| Reliability       | Retry transient failures with bounded retry policies                  |
| Security          | Enforce organization isolation                                        |
| Maintainability   | Use modular architecture and typed interfaces                         |
| Observability     | Maintain structured logs and request IDs                              |
| Availability      | Display provider health and failures                                  |
| Data integrity    | Use transactions for critical database operations                     |
| Extensibility     | Support future provider categories                                    |
| API compatibility | Use versioned public API endpoints                                    |
| AI accuracy       | Ground documentation answers in retrieved sources                     |

For a portfolio project, these should be treated as engineering targets rather than claims of production-grade uptime or guaranteed performance.

## **13. Development Roadmap**

I recommend developing this project in stages. Do not start with RAG or MCP immediately. First build the underlying financial data infrastructure, because those AI features should actually use your application.

## **Phase 1 — Foundation**

Must complete first

**Estimated duration: 2 weeks**

- Set up Next.js, TypeScript and project structure.
- Configure PostgreSQL.
- Configure Redis and Docker Compose.
- Design database schema.
- Implement authentication.
- Implement organizations and memberships.
- Implement roles and permissions.
- Create initial dashboard layout.

## **Phase 2 — Financial API Marketplace**

Core product

**Estimated duration: 2 weeks**

- Create provider registry.
- Create provider categories.
- Implement connector interface.
- Integrate Frankfurter.
- Integrate cryptocurrency provider.
- Build mock banking provider.
- Build mock payment provider.
- Implement connection management.
- Build marketplace UI.

## **Phase 3 — API Gateway**

Core product

**Estimated duration: 2–3 weeks**

- Build API key management.
- Implement API authentication.
- Build unified endpoints.
- Implement response normalization.
- Implement standardized error handling.
- Implement provider routing.
- Add API request logging.
- Build API playground.

## **Phase 4 — Redis and Background Processing**

Advanced backend

**Estimated duration: 1–2 weeks**

- Implement Redis caching.
- Implement distributed rate limiting.
- Implement usage counters.
- Configure BullMQ.
- Build provider health-check jobs.
- Build usage aggregation jobs.
- Implement webhook delivery.
- Implement retries and failure handling.

## **Phase 5 — RAG Assistant**

AI engineering

**Estimated duration: 2–3 weeks**

- Implement documentation ingestion.
- Implement document parsing.
- Implement chunking.
- Generate embeddings locally.
- Store embeddings in pgvector.
- Implement semantic retrieval.
- Implement metadata filtering.
- Connect local LLM using Ollama.
- Build conversational assistant.
- Implement citations and source references.
- Create a RAG evaluation dataset.

## **Phase 6 — MCP Server**

AI engineering

**Estimated duration: 1–2 weeks**

- Create standalone MCP server.
- Implement MCP authentication.
- Register provider discovery tools.
- Register documentation search tools.
- Register financial data tools.
- Implement organization authorization.
- Add MCP invocation logging.
- Test with an MCP-compatible AI client.

## **Phase 7 — Testing and Portfolio Release**

Final stage

**Estimated duration: 1–2 weeks**

- Write unit tests.
- Write API integration tests.
- Write authorization and tenant-isolation tests.
- Test Redis rate limiting.
- Test provider failures.
- Test RAG retrieval quality.
- Test MCP tool execution.
- Add Docker deployment instructions.
- Create architecture diagrams.
- Record product demonstration.
- Write portfolio case study.

Estimated overall timeline: approximately 11–16 weeks, assuming consistent development. The actual duration depends on available development time and how deeply you implement each module.

## **14. Free Resources and Infrastructure Strategy**

Your most important constraint is that you don't want to spend money on this project.

The recommended approach is to make the entire application runnable locally.

### **Local development infrastructure**

| Resource        | Recommended choice      | Cost                 |
| --------------- | ----------------------- | -------------------- |
| Frontend        | Next.js                 | Free / open source   |
| Database        | PostgreSQL              | Free / open source   |
| Vector database | pgvector                | Free / open source   |
| Cache           | Redis Community Edition | Free / open source   |
| Queue           | BullMQ                  | Free / open source   |
| AI models       | Ollama                  | Free / open source   |
| Embeddings      | Local embedding model   | Free                 |
| Containers      | Docker Compose          | Free                 |
| Version control | GitHub                  | Free tier            |
| Testing         | Vitest + Playwright     | Free / open source   |
| API testing     | Bruno                   | Free / open source   |
| Documentation   | OpenAPI                 | Free / open standard |

**One important point:** Local Ollama inference is free to use, but it consumes your computer's memory and processing power. Choose smaller models if your hardware is limited.

### **Suggested Docker services**

```
services:
  postgres:
    image: pgvector/pgvector:pg17
    environment:
      POSTGRES_DB: fintech_hub
      POSTGRES_USER: postgres
      POSTGRES_PASSWORD: local_password
    ports:
      - "5432:5432"

  redis:
    image: redis:7-alpine
    ports:
      - "6379:6379"

  ollama:
    image: ollama/ollama
    ports:
      - "11434:11434"
```

This is an initial infrastructure illustration; production deployments need proper secrets, persistent volumes, restricted network exposure, and health checks.

### **Deployment strategy**

For the first version:

- Run everything locally using Docker Compose.
- Push source code to GitHub.
- Publish a public repository with setup instructions.
- Create a recorded product walkthrough.
- Publish architecture diagrams and the case study on your portfolio website.

You do not need to pay for a cloud deployment to demonstrate the engineering quality of the application.

Next.js also supports self-hosting through Node.js and Docker, so this approach is compatible with the intended stack.&#x20;

[image](https://www.google.com/s2/favicons?domain=https://nextjs.org\&sz=32)

Next.js+1



## **15. MVP Scope vs Advanced Scope**

One risk with this project is that it can become too large. You should distinguish the features required for a working first release from features that demonstrate advanced engineering.

| Feature                        | Priority | Release  |
| ------------------------------ | -------- | -------- |
| Authentication                 | P0       | MVP      |
| Organizations and teams        | P0       | MVP      |
| Role-based access              | P0       | MVP      |
| API marketplace                | P0       | MVP      |
| Provider connectors            | P0       | MVP      |
| Provider connection management | P0       | MVP      |
| API key management             | P0       | MVP      |
| Unified API gateway            | P0       | MVP      |
| Response normalization         | P0       | MVP      |
| API request logs               | P0       | MVP      |
| Redis caching                  | P0       | MVP      |
| Rate limiting                  | P0       | MVP      |
| Usage analytics                | P1       | Advanced |
| Background jobs                | P1       | Advanced |
| Webhooks                       | P1       | Advanced |
| Provider health monitoring     | P1       | Advanced |
| RAG assistant                  | P1       | AI       |
| MCP server                     | P1       | AI       |
| Provider failover              | P2       | Advanced |
| RAG evaluation framework       | P2       | AI       |
| Advanced analytics             | P2       | Advanced |
| API version management         | P2       | Advanced |

P0 means essential for the first working release. P1 and P2 can follow.

**My recommendation:** Your final portfolio version should include the API marketplace, gateway, Redis, multi-tenancy, RAG and MCP. These are the features that make this project substantially more interesting than a conventional CRUD application.

## **16. Acceptance Criteria**

The project should not be considered complete simply because all dashboard pages exist.

It should demonstrate actual working functionality.

| Area            | Acceptance criteria                                          |
| --------------- | ------------------------------------------------------------ |
| Authentication  | Users can register, log in and manage sessions               |
| Multi-tenancy   | Organization data remains isolated                           |
| RBAC            | Unauthorized actions are rejected                            |
| Marketplace     | Providers can be discovered and inspected                    |
| Connectors      | Multiple provider adapters work                              |
| API gateway     | Unified endpoints return normalized data                     |
| API keys        | Keys can be generated, validated and revoked                 |
| Redis           | Caching and rate limits work correctly                       |
| Monitoring      | Requests and failures are observable                         |
| Background jobs | Jobs can retry and recover from failures                     |
| RAG             | Answers reference relevant documentation                     |
| MCP             | External AI clients can discover and invoke authorized tools |
| Security        | Secrets are protected and logs are redacted                  |
| Testing         | Core business logic and security rules are tested            |

### **Five important demonstration scenarios**

These are particularly important for your final portfolio presentation.

1\. **Multi-tenant isolation:** Log in as two different organizations and demonstrate that their connections, API keys and logs are isolated.

2\. **Provider normalization:** Request the same financial data from two different providers and demonstrate a consistent response structure.

3\. **Redis rate limiting:** Exceed the API request limit and demonstrate how Redis rejects additional requests.

4\. **RAG documentation assistant:** Ask a complicated integration question and demonstrate how the assistant retrieves documentation and generates an answer with sources.

5\. **MCP integration:** Connect an AI client to your MCP server and demonstrate that it can discover providers and retrieve authorized financial information.

## **17. Portfolio Case Study Requirements**

Remember that the final objective is to showcase this project on your portfolio website, not to operate a commercial SaaS business.

Your case study should explain the engineering challenges and decisions, not just display screenshots.

### **Suggested case study structure**

1. Project introduction.
2. Problem statement.
3. Why financial API integrations are difficult.
4. Product vision.
5. Research and requirements.
6. System architecture.
7. Database architecture and ER diagram.
8. Multi-tenancy implementation.
9. Provider connector architecture.
10. API gateway implementation.
11. Redis caching and rate limiting.
12. RAG architecture and implementation.
13. MCP server architecture.
14. Security implementation.
15. Challenges and solutions.
16. Testing and performance results.
17. What I learned.
18. Future improvements.

### **Evidence to collect while building**

- Screenshots of the dashboard.
- Database ER diagrams.
- Architecture diagrams.
- API request and response examples.
- Redis caching demonstrations.
- Rate-limit test results.
- RAG retrieval examples.
- MCP tool execution demonstrations.
- Unit and integration test results.
- GitHub repository and README.

This evidence will make your portfolio case study much stronger than a simple project description.

## **18. What You Will Learn From This Project**

This is probably the most important section because you specifically want this project to be a learning experience.

## **Learning roadmap**

**1. Advanced Next.js and TypeScript**

App Router, Route Handlers, Server Components, middleware, validation, application architecture.

Strong coverage

**2. PostgreSQL and Database Engineering**

Relational modeling, joins, indexing, transactions, JSONB, vector search, RLS and query optimization.

Strong coverage

**3. Redis and Distributed Systems**

Caching, TTL, atomic counters, distributed rate limiting, queues and job processing.

Strong coverage

**4. FinTech and Financial Data**

Financial data providers, exchange rates, market data, payment workflows, data freshness, provenance and financial API infrastructure.

Strong coverage

**5. API Engineering**

API gateways, authentication, OAuth, API keys, normalization, webhooks, versioning and provider adapters.

Strong coverage

**6. Artificial Intelligence and RAG**

Embeddings, vector databases, chunking, retrieval, LLM integration, prompt injection protection and evaluation.

Strong coverage

**7. MCP and AI Agents**

MCP servers, tool discovery, tool execution, JSON-RPC, authorization and AI agent integrations.

Strong coverage

**8. Software Architecture and DevOps**

Modular monolith, design patterns, Docker, CI/CD, testing, observability and deployment.

Strong coverage

## **19. Important Product Decisions**

I would establish the following decisions before writing code.

| Decision              | Recommendation                     |
| --------------------- | ---------------------------------- |
| Architecture          | Modular monolith                   |
| Frontend/backend      | Next.js + TypeScript               |
| Database              | PostgreSQL                         |
| ORM                   | Prisma                             |
| Vector search         | pgvector                           |
| Cache                 | Redis                              |
| Background processing | BullMQ                             |
| AI                    | Ollama + local models              |
| RAG                   | Custom implementation initially    |
| MCP                   | Separate MCP server                |
| Authentication        | Auth.js or Better Auth             |
| API documentation     | OpenAPI + Scalar                   |
| Testing               | Vitest + Playwright                |
| Infrastructure        | Docker Compose                     |
| Financial providers   | Public APIs + mock providers       |
| Payments              | Simulated only                     |
| Deployment            | Local first, optional free hosting |

One architectural distinction worth preserving: the MCP server you build for financial data access is different from Next.js's development-tools MCP integration. The former is a product feature for AI clients; the latter helps coding agents inspect a running Next.js application.&#x20;

[image](https://www.google.com/s2/favicons?domain=https://nextjs.org\&sz=32)

Next.js



## **20. Final Product Definition**

# **Financial API Marketplace & Data Connector Hub**

Final product positioning

A unified financial data integration platform that allows developers and organizations to discover, connect, manage and consume financial APIs through standardized interfaces, while providing AI-powered documentation assistance and MCP-based access for AI agents.

**Core product pillars**

**API Marketplace**

Provider discovery and connections

**API Infrastructure**

Gateway and normalization

**RAG Assistant**

Intelligent documentation search

**MCP Integration**

Financial data for AI agents

**Final technology stack**

`Next.js + TypeScript + PostgreSQL + Prisma + pgvector + Redis + BullMQ + Ollama + MCP + Docker`

**Project classification**

Project complexity

**Advanced**

Development model

**Personal / Portfolio**

Infrastructure budget

**₹0 target**

Primary output

**Working application + case study**

## **My recommendation before you start coding**

There are three things I particularly want you to focus on:

**1. Don't build just another API dashboard.**

The actual engineering value is the provider adapter architecture, standardized API gateway, multi-tenant data model and reliable request processing.

**2. Don't treat RAG and MCP as decorative AI features.**

Your RAG assistant should genuinely understand your provider documentation. Your MCP server should genuinely retrieve financial information through your platform. This will make your AI implementation meaningful.

**3. Build with real engineering constraints.**

Simulate provider failures, test concurrent API requests, handle invalid credentials, enforce tenant isolation, and measure caching performance. These are the things that turn a portfolio project into an impressive engineering case study.

**I would use this PRD as the baseline specification and implement the project phase by phase, without trying to build everything simultaneously.**

The next logical artifact is a detailed **Technical Design Document (TDD)** covering the folder structure, module boundaries, database schema, API endpoint contracts, Redis architecture, RAG pipeline and MCP tool definitions before implementation begins.