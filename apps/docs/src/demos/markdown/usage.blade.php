@php($content = '# Frame AI Markdown

This component uses **CommonMark** with block-level memoization for streaming performance.

## Features

- Headings, lists, and links
- Inline `code` snippets
- Fenced code blocks with syntax highlighting

```tsx
<ChatMessage.Assistant>
  <ChatMessage.Avatar alt="Assistant" fallback="AI" show />
  <ChatMessage.Body>
    <ChatMessage.Content>
      <Markdown>{response}</Markdown>
    </ChatMessage.Content>
  </ChatMessage.Body>
</ChatMessage.Assistant>
```

> AI responses can include rich formatting without coupling to any SDK.
')
<div style="width:640px;max-width:100%"><x-jds::markdown id="markdown-usage" :content="$content"  /></div>
