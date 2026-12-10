@php($content = '# Streaming demo

Each token update only re-renders changed markdown blocks.

1. First item
2. Second item
3. Third item

```js
console.log("streaming markdown");
```
')
<div style="width:640px;max-width:100%"><x-jds::markdown id="markdown-streaming" :content="$content" is-streaming /></div>
<script>
    const markdown = document.getElementById('markdown-streaming');
    const fullText = markdown.dataset.markdownSource;
    markdown.value = '';
    let length = 0;
    const timer = setInterval(() => {
        length += 8;
        markdown.value = fullText.slice(0, length);
        if (length >= fullText.length) { clearInterval(timer); markdown.isStreaming = false; }
    }, 120);
</script>
