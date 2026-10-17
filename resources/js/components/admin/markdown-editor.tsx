import { useHttp } from '@inertiajs/react';
import { useState } from 'react';
import { Textarea } from '@/components/ui/textarea';
import { cn } from '@/lib/utils';
import { preview } from '@/routes/admin/news';

/**
 * A Markdown textarea with a preview tab rendered by the server, so the preview
 * matches exactly what the public page shows.
 */
export default function MarkdownEditor({
    id,
    value,
    onChange,
}: {
    id: string;
    value: string;
    onChange: (value: string) => void;
}) {
    const [tab, setTab] = useState<'write' | 'preview'>('write');
    const [html, setHtml] = useState('');
    const http = useHttp<{ content: string }, { html: string }>({
        content: '',
    });

    async function showPreview() {
        setTab('preview');
        http.transform(() => ({ content: value }));
        const response = await http.post(preview.url());
        setHtml(response.html);
    }

    const tabClass = (active: boolean) =>
        cn(
            'rounded-md px-3 py-1.5 text-sm font-medium',
            active
                ? 'bg-muted text-foreground'
                : 'text-muted-foreground hover:text-foreground',
        );

    return (
        <div className="space-y-2">
            <div className="flex gap-1" role="tablist">
                <button
                    type="button"
                    role="tab"
                    aria-selected={tab === 'write'}
                    className={tabClass(tab === 'write')}
                    onClick={() => setTab('write')}
                >
                    Write
                </button>
                <button
                    type="button"
                    role="tab"
                    aria-selected={tab === 'preview'}
                    className={tabClass(tab === 'preview')}
                    onClick={() => void showPreview()}
                >
                    Preview
                </button>
            </div>

            {tab === 'write' ? (
                <Textarea
                    id={id}
                    rows={16}
                    value={value}
                    onChange={(event) => onChange(event.target.value)}
                    className="font-mono"
                />
            ) : (
                <div className="min-h-64 rounded-md border p-4">
                    {http.processing ? (
                        <div className="animate-pulse space-y-2">
                            <div className="h-4 w-3/4 rounded bg-muted" />
                            <div className="h-4 w-1/2 rounded bg-muted" />
                        </div>
                    ) : html ? (
                        <div
                            className="post-content"
                            dangerouslySetInnerHTML={{ __html: html }}
                        />
                    ) : (
                        <p className="text-sm text-muted-foreground">
                            Nothing to preview yet.
                        </p>
                    )}
                </div>
            )}

            <details className="text-sm text-muted-foreground">
                <summary className="cursor-pointer">Formatting help</summary>
                <ul className="mt-2 space-y-1 font-mono">
                    <li>## Heading</li>
                    <li>**bold** and *italic*</li>
                    <li>[link text](https://example.com)</li>
                    <li>- bullet point</li>
                    <li>1. numbered item</li>
                    <li>&gt; quote</li>
                    <li>A blank line starts a new paragraph.</li>
                </ul>
            </details>
        </div>
    );
}
