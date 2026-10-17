import PublicLayout from '@/components/public-layout';
import Seo from '@/components/seo';
import { faqs } from '@/content/faq';
import type { FaqEntry } from '@/content/faq';

type AnsweredFaq = FaqEntry & { answer: string };

export default function Faq() {
    const answered = faqs.filter(
        (faq): faq is AnsweredFaq => faq.answer !== null,
    );

    return (
        <PublicLayout>
            <Seo
                title="Questions and answers"
                description="Tickets, door times and everything else you might want to know before a screening at Epping at the Movies."
                jsonLd={{
                    '@context': 'https://schema.org',
                    '@type': 'FAQPage',
                    mainEntity: answered.map((faq) => ({
                        '@type': 'Question',
                        name: faq.question,
                        acceptedAnswer: { '@type': 'Answer', text: faq.answer },
                    })),
                }}
            />
            <h1
                style={{
                    fontFamily: 'var(--font-display)',
                    fontWeight: 700,
                    fontSize: 'clamp(2.2rem, 5vw, 3.4rem)',
                    margin: '0 0 32px',
                }}
            >
                Questions and answers
            </h1>
            <dl style={{ maxWidth: '62ch', margin: 0 }}>
                {answered.map((faq) => (
                    <div key={faq.question} style={{ marginBottom: 32 }}>
                        <dt
                            style={{
                                fontFamily: 'var(--font-display)',
                                fontWeight: 700,
                                fontSize: '1.375rem',
                                marginBottom: 8,
                            }}
                        >
                            {faq.question}
                        </dt>
                        <dd
                            style={{
                                margin: 0,
                                fontSize: '1.125rem',
                                lineHeight: 1.6,
                                color: 'var(--ink-700)',
                            }}
                        >
                            {faq.answer}
                        </dd>
                    </div>
                ))}
            </dl>
        </PublicLayout>
    );
}
