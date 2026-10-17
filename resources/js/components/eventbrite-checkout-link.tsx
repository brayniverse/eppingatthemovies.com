import { useEffect, useId, useState } from 'react';
import type { CSSProperties, ReactNode } from 'react';

type EventbriteWidgets = {
    createWidget: (options: {
        widgetType: 'checkout';
        eventId: string;
        modal: true;
        modalTriggerElementId: string;
        onOrderComplete?: () => void;
    }) => void;
};

declare global {
    interface Window {
        EBWidgets?: EventbriteWidgets;
    }
}

const scriptUrl = 'https://www.eventbrite.com/static/widgets/eb_widgets.js';

let widgetsLoading: Promise<EventbriteWidgets | null> | null = null;

/**
 * Load Eventbrite's widget script once, resolving to null if it cannot load.
 */
function loadEventbriteWidgets(): Promise<EventbriteWidgets | null> {
    widgetsLoading ??= new Promise((resolve) => {
        if (window.EBWidgets) {
            resolve(window.EBWidgets);

            return;
        }

        const script = document.createElement('script');
        script.src = scriptUrl;
        script.async = true;
        script.onload = () => resolve(window.EBWidgets ?? null);
        script.onerror = () => resolve(null);
        document.head.appendChild(script);
    });

    return widgetsLoading;
}

/**
 * A booking link that opens Eventbrite's checkout in a modal on the page, falling back to the
 * Eventbrite event page until the widget has loaded or when it cannot load.
 */
export default function EventbriteCheckoutLink({
    eventId,
    url,
    className,
    style,
    children,
}: {
    eventId: string | null;
    url: string;
    className?: string;
    style?: CSSProperties;
    children: ReactNode;
}) {
    const triggerId = `eventbrite-checkout-${useId().replace(/[^a-zA-Z0-9-]/g, '')}`;
    const [widgets, setWidgets] = useState<EventbriteWidgets | null>(null);

    useEffect(() => {
        if (!eventId) {
            return;
        }

        let active = true;

        loadEventbriteWidgets().then((loaded) => {
            if (active) {
                setWidgets(loaded);
            }
        });

        return () => {
            active = false;
        };
    }, [eventId]);

    useEffect(() => {
        if (widgets && eventId) {
            widgets.createWidget({
                widgetType: 'checkout',
                eventId,
                modal: true,
                modalTriggerElementId: triggerId,
            });
        }
    }, [widgets, eventId, triggerId]);

    if (widgets && eventId) {
        return (
            <button
                id={triggerId}
                type="button"
                className={className}
                style={style}
            >
                {children}
            </button>
        );
    }

    return (
        <a
            href={url}
            target="_blank"
            rel="noopener noreferrer"
            className={className}
            style={style}
        >
            {children}
        </a>
    );
}
