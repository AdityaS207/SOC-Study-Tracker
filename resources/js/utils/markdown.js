function escapeHtml(text) {
    return String(text).replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    })[char]);
}

function renderInline(text) {
    const codeParts = [];

    let result = escapeHtml(text).replace(/`([^`]+)`/g, (_, code) => {
        const index = codeParts.push(code) - 1;
        return `%%CODE_${index}%%`;
    });

    result = result
        .replace(/\*\*([^*]+)\*\*/g, '<strong>$1</strong>')
        .replace(/\*([^*]+)\*/g, '<em>$1</em>');

    result = result.replace(/%%CODE_(\d+)%%/g, (_, index) => {
        return `<code>${codeParts[Number(index)]}</code>`;
    });

    return result;
}

export function renderMarkdown(source = '') {
    const lines = String(source).split('\n');
    const output = [];

    let listType = null;
    let codeBlock = false;

    const closeList = () => {
        if (listType) {
            output.push(`</${listType}>`);
            listType = null;
        }
    };

    for (const line of lines) {
        let match;

        if (line.startsWith('```')) {
            closeList();

            if (codeBlock) {
                output.push('</code></pre>');
            } else {
                output.push('<pre><code>');
            }

            codeBlock = !codeBlock;
            continue;
        }

        if (codeBlock) {
            output.push(escapeHtml(line));
            continue;
        }

        if ((match = line.match(/^(#{1,3}) (.*)$/))) {
            closeList();

            const level = match[1].length;
            output.push(
                `<h${level}>${renderInline(match[2])}</h${level}>`
            );
        } else if ((match = line.match(/^\s*[-*] (.*)$/))) {
            if (listType !== 'ul') {
                closeList();
                output.push('<ul>');
                listType = 'ul';
            }

            output.push(`<li>${renderInline(match[1])}</li>`);
        } else if ((match = line.match(/^\d+\. (.*)$/))) {
            if (listType !== 'ol') {
                closeList();
                output.push('<ol>');
                listType = 'ol';
            }

            output.push(`<li>${renderInline(match[1])}</li>`);
        } else if (!line.trim()) {
            closeList();
        } else {
            closeList();
            output.push(`<p>${renderInline(line)}</p>`);
        }
    }

    closeList();

    if (codeBlock) {
        output.push('</code></pre>');
    }

    return output.join('\n');
}