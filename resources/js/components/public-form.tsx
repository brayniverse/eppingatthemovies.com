import { useEffect, useRef } from 'react';
import type { ReactNode } from 'react';

export const fieldStyle = {
    width: '100%',
    minHeight: 52,
    padding: '12px 14px',
    borderRadius: 8,
    border: '2px solid var(--ink-500)',
    background: 'white',
    color: 'var(--ink-900)',
    font: 'inherit',
    fontSize: '1.125rem',
} as const;

export const checkboxStyle = {
    width: 24,
    height: 24,
    flexShrink: 0,
    marginTop: 2,
    accentColor: 'var(--plum-600)',
} as const;

const errorColour = '#9b1c12';

/**
 * The attributes that tie an input to its label, hint and error.
 */
export type FieldInputProps = {
    id: string;
    'aria-describedby'?: string;
    'aria-invalid'?: true;
};

/**
 * A labelled form field that says in words whether it is required, with an optional hint and
 * an error shown above the input and announced with it.
 */
export function Field({
    id,
    label,
    required = false,
    hint,
    error,
    children,
}: {
    id: string;
    label: string;
    required?: boolean;
    hint?: string;
    error?: string;
    children: (input: FieldInputProps) => ReactNode;
}) {
    const describedBy = [hint && `${id}-hint`, error && `${id}-error`]
        .filter(Boolean)
        .join(' ');

    return (
        <div
            style={{
                display: 'grid',
                gap: 6,
                paddingLeft: error ? 14 : 0,
                borderLeft: error ? `4px solid ${errorColour}` : undefined,
            }}
        >
            <label htmlFor={id} style={{ fontWeight: 700 }}>
                {label}{' '}
                <span style={{ fontWeight: 400 }}>
                    {required ? '(required)' : '(optional)'}
                </span>
            </label>
            {hint && (
                <p id={`${id}-hint`} style={{ margin: 0 }}>
                    {hint}
                </p>
            )}
            {error && <FieldError id={`${id}-error`} message={error} />}
            {children({
                id,
                'aria-describedby': describedBy || undefined,
                'aria-invalid': error ? true : undefined,
            })}
        </div>
    );
}

/**
 * An error message for a field or group of fields.
 */
export function FieldError({ id, message }: { id: string; message: string }) {
    return (
        <p id={id} style={{ margin: 0, color: errorColour, fontWeight: 700 }}>
            <span className="sr-only">Error: </span>
            {message}
        </p>
    );
}

/**
 * A list of everything wrong with a submitted form, which takes focus so screen readers announce
 * it and each message links to the field it is about.
 *
 * @param fields Maps each error key to the id of the field it belongs to, in the order the
 *               fields appear on the page.
 */
export function ErrorSummary({
    errors,
    fields,
}: {
    errors: Record<string, string | undefined>;
    fields: Record<string, string>;
}) {
    const summary = useRef<HTMLDivElement>(null);
    const messages = Object.entries(fields)
        .map(([key, fieldId]) => ({ fieldId, message: errors[key] }))
        .filter((entry): entry is { fieldId: string; message: string } =>
            Boolean(entry.message),
        );
    const signature = messages.map((m) => m.message).join('|');

    useEffect(() => {
        if (signature) {
            summary.current?.focus();
        }
    }, [signature]);

    if (messages.length === 0) {
        return null;
    }

    return (
        <div
            ref={summary}
            tabIndex={-1}
            role="alert"
            aria-labelledby="error-summary-title"
            style={{
                padding: '20px 24px',
                border: `4px solid ${errorColour}`,
                borderRadius: 8,
                background: 'white',
            }}
        >
            <h2
                id="error-summary-title"
                style={{ fontSize: '1.375rem', margin: '0 0 12px' }}
            >
                There is a problem
            </h2>
            <ul style={{ margin: 0, paddingLeft: 20, display: 'grid', gap: 8 }}>
                {messages.map(({ fieldId, message }) => (
                    <li key={fieldId}>
                        <a
                            href={`#${fieldId}`}
                            style={{ color: errorColour, fontWeight: 700 }}
                        >
                            {message}
                        </a>
                    </li>
                ))}
            </ul>
        </div>
    );
}
