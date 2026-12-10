@php($content = '# Streamdown demo

Streamdown repairs incomplete markdown while a response streams, so partially typed blocks stay readable.

- Animated words for newly streamed text
- Built-in caret while the response is active
- Graceful handling for unfinished code fences

```tsx
<Streamdown animated caret="block" isAnimating={isStreaming}>
  {response}
</Streamdown>
```
')
<div style="width:640px;max-width:100%"><x-jds::stream-markdown id="markdown-with-streamdown" :content="$content" is-streaming repair-incomplete animated caret="block" /></div>
<script>
    const markdown = document.getElementById('markdown-with-streamdown');
    const fullText = markdown.dataset.markdownSource;
    markdown.value = '';
    let length = 0;
    const timer = setInterval(() => {
        length += 8;
        markdown.value = fullText.slice(0, length);
        if (length >= fullText.length) clearInterval(timer);
    }, 120);
</script>
