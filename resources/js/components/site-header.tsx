import { Link, router, usePage } from '@inertiajs/react';
import { ChevronDown, Menu, X } from 'lucide-react';
import { useState } from 'react';
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuLabel,
    DropdownMenuSeparator,
    DropdownMenuTrigger,
} from '@/components/ui/dropdown-menu';
import { dashboard, home, login, logout, visit, whatsOn } from '@/routes';
import { index as adminIndex } from '@/routes/admin';
import { index as newsIndex } from '@/routes/news';
import { index as newsletterIndex } from '@/routes/newsletter';
import { edit } from '@/routes/profile';
import { create as volunteerCreate } from '@/routes/volunteer';
import type { AdminSection } from '@/types/admin';
import type { Auth } from '@/types/auth';

const siteLinks = [
    ["What's on", whatsOn().url],
    ['News', newsIndex().url],
    ['Newsletter', newsletterIndex().url],
    ['Visit', visit().url],
    ['Volunteer', volunteerCreate().url],
] as const;

type AccountProps = {
    auth: Auth;
    adminSections: AdminSection[];
};

type HeaderAction = {
    label: string;
    href: string;
};

/**
 * Whether the visitor is on the page a link points to, or a page beneath it.
 */
export function isCurrent(currentPath: string, href: string): boolean {
    const linkPath = new URL(href, 'http://localhost').pathname;

    return currentPath === linkPath || currentPath.startsWith(`${linkPath}/`);
}

/**
 * The signed-in visitor's account pages, with admin only for those who can use it.
 */
function useAccountLinks(): [string, string][] {
    const { adminSections } = usePage<AccountProps>().props;

    return [
        ['My bookings', dashboard().url],
        ['Settings', edit().url],
        ...(adminSections.length > 0
            ? [['Admin', adminIndex().url] as [string, string]]
            : []),
    ];
}

function signOut(): void {
    router.flushAll();
}

/**
 * The visitor's account menu. Its dropdown is portalled into `container` (the header) so it
 * stays inside the banner landmark.
 */
function AccountMenu({
    currentPath,
    container,
}: {
    currentPath: string;
    container: HTMLElement | null;
}) {
    const { user } = usePage<AccountProps>().props.auth;
    const accountLinks = useAccountLinks();

    if (!user) {
        return (
            <Link
                href={login()}
                className="eatm-nav-link"
                aria-current={
                    isCurrent(currentPath, login().url) ? 'page' : undefined
                }
            >
                Sign in
            </Link>
        );
    }

    const firstName = user.name.trim().split(/\s+/)[0];
    const isOnAccountPage = accountLinks.some(([, href]) =>
        isCurrent(currentPath, href),
    );

    return (
        <DropdownMenu modal={false}>
            <DropdownMenuTrigger
                className="eatm-nav-link eatm-account-trigger"
                data-current={isOnAccountPage ? '' : undefined}
            >
                <span className="eatm-account-name">{firstName}</span>
                <span className="sr-only">, account menu</span>
                <ChevronDown size={20} aria-hidden="true" />
            </DropdownMenuTrigger>
            <DropdownMenuContent
                container={container}
                align="end"
                sideOffset={8}
                className="eatm-page eatm-account-menu"
            >
                <DropdownMenuLabel className="eatm-account-menu-label">
                    Signed in as {user.name}
                    <span className="eatm-account-menu-email">
                        {user.email}
                    </span>
                </DropdownMenuLabel>
                <DropdownMenuSeparator className="eatm-account-menu-separator" />
                {accountLinks.map(([label, href]) => (
                    <DropdownMenuItem
                        key={label}
                        asChild
                        className="eatm-account-menu-item"
                    >
                        <Link
                            href={href}
                            aria-current={
                                isCurrent(currentPath, href)
                                    ? 'page'
                                    : undefined
                            }
                        >
                            {label}
                        </Link>
                    </DropdownMenuItem>
                ))}
                <DropdownMenuSeparator className="eatm-account-menu-separator" />
                <DropdownMenuItem asChild className="eatm-account-menu-item">
                    <Link
                        href={logout()}
                        as="button"
                        onClick={signOut}
                        data-test="logout-button"
                    >
                        Sign out
                    </Link>
                </DropdownMenuItem>
            </DropdownMenuContent>
        </DropdownMenu>
    );
}

const mobileLinkStyle = {
    display: 'block',
    width: '100%',
    padding: '16px 4px',
    fontFamily: 'var(--font-ui)',
    fontWeight: 500,
    fontSize: '1.125rem',
    color: 'var(--ink-900)',
    textAlign: 'left',
    textDecoration: 'none',
    background: 'transparent',
    border: 0,
    borderBottom: '1px solid var(--eatm-border)',
    cursor: 'pointer',
} as const;

function MobileMenu({
    currentPath,
    onNavigate,
}: {
    currentPath: string;
    onNavigate: () => void;
}) {
    const { user } = usePage<AccountProps>().props.auth;
    const accountLinks = useAccountLinks();

    const renderLink = ([label, href]: readonly [string, string]) => (
        <li key={label}>
            <Link
                href={href}
                onClick={onNavigate}
                aria-current={isCurrent(currentPath, href) ? 'page' : undefined}
                style={mobileLinkStyle}
            >
                {label}
            </Link>
        </li>
    );

    return (
        <nav
            id="mobile-menu"
            aria-label="Main"
            style={{
                borderTop: '1px solid var(--eatm-border)',
                background: 'var(--cream-50)',
                padding: '8px var(--gutter) 16px',
            }}
        >
            <ul style={{ listStyle: 'none', margin: 0, padding: 0 }}>
                {siteLinks.map(renderLink)}
                {!user && renderLink(['Sign in', login().url])}
            </ul>
            {user && (
                <>
                    <p
                        id="mobile-account-heading"
                        style={{
                            margin: '24px 4px 0',
                            fontFamily: 'var(--font-ui)',
                            fontWeight: 700,
                            fontSize: '1rem',
                            color: 'var(--ink-700)',
                        }}
                    >
                        Signed in as {user.name}
                    </p>
                    <ul
                        aria-labelledby="mobile-account-heading"
                        style={{ listStyle: 'none', margin: 0, padding: 0 }}
                    >
                        {accountLinks.map(renderLink)}
                        <li>
                            <Link
                                href={logout()}
                                as="button"
                                onClick={signOut}
                                style={mobileLinkStyle}
                            >
                                Sign out
                            </Link>
                        </li>
                    </ul>
                </>
            )}
        </nav>
    );
}

/**
 * The header for every public page, showing whether the visitor is signed in.
 */
export default function SiteHeader({ action }: { action?: HeaderAction }) {
    const [open, setOpen] = useState(false);
    const [headerElement, setHeaderElement] = useState<HTMLElement | null>(
        null,
    );
    const currentPath = usePage().url.split('?')[0];

    return (
        <header
            ref={setHeaderElement}
            style={{
                position: 'sticky',
                top: 0,
                zIndex: 30,
                background: 'rgba(251, 246, 236, 0.92)',
                backdropFilter: 'blur(12px)',
                WebkitBackdropFilter: 'blur(12px)',
                borderBottom: '1px solid var(--eatm-border)',
            }}
        >
            <div
                aria-hidden="true"
                className="eatm-awning-band"
                style={{ height: 8 }}
            />
            <div
                className="eatm-container"
                style={{
                    padding: '14px var(--gutter)',
                    display: 'flex',
                    alignItems: 'center',
                    gap: 'var(--s-5)',
                }}
            >
                <Link
                    href={home()}
                    style={{
                        textDecoration: 'none',
                        display: 'flex',
                        alignItems: 'center',
                        gap: 12,
                        flexShrink: 0,
                    }}
                >
                    <img
                        src="/images/tree-plum.svg"
                        alt=""
                        style={{ height: 48, display: 'block' }}
                    />
                    <span
                        style={{
                            fontFamily: 'var(--font-display)',
                            fontWeight: 700,
                            fontSize: '1.375rem',
                            color: 'var(--plum-700)',
                            letterSpacing: '0.005em',
                            whiteSpace: 'nowrap',
                            lineHeight: 1.05,
                        }}
                    >
                        Epping{' '}
                        <span
                            style={{
                                fontStyle: 'italic',
                                fontWeight: 400,
                                color: 'var(--plum-600)',
                            }}
                        >
                            at the
                        </span>{' '}
                        Movies
                    </span>
                </Link>

                <nav
                    aria-label="Main"
                    className="eatm-nav-desktop"
                    style={{
                        marginLeft: 'auto',
                        gap: 'var(--s-5)',
                        alignItems: 'center',
                    }}
                >
                    {siteLinks.map(([label, href]) => (
                        <Link
                            key={label}
                            href={href}
                            className="eatm-nav-link"
                            aria-current={
                                isCurrent(currentPath, href)
                                    ? 'page'
                                    : undefined
                            }
                        >
                            {label}
                        </Link>
                    ))}
                    <AccountMenu
                        currentPath={currentPath}
                        container={headerElement}
                    />
                    {action && (
                        <a
                            href={action.href}
                            className="eatm-btn eatm-btn-marquee"
                        >
                            {action.label}
                        </a>
                    )}
                </nav>

                <div
                    className="eatm-nav-mobile"
                    style={{
                        marginLeft: 'auto',
                        gap: 10,
                        alignItems: 'center',
                    }}
                >
                    {action && (
                        <a
                            href={action.href}
                            className="eatm-btn eatm-btn-marquee eatm-hide-narrow"
                            style={{
                                padding: '10px 16px',
                                fontSize: '1rem',
                                minHeight: 44,
                            }}
                        >
                            {action.label}
                        </a>
                    )}
                    <button
                        type="button"
                        aria-label={open ? 'Close menu' : 'Open menu'}
                        aria-expanded={open}
                        aria-controls="mobile-menu"
                        onClick={() => setOpen(!open)}
                        style={{
                            width: 48,
                            height: 48,
                            borderRadius: 8,
                            border: '1.5px solid var(--eatm-border-strong)',
                            background: 'transparent',
                            cursor: 'pointer',
                            display: 'flex',
                            alignItems: 'center',
                            justifyContent: 'center',
                            color: 'var(--plum-700)',
                        }}
                    >
                        {open ? <X size={24} /> : <Menu size={24} />}
                    </button>
                </div>
            </div>

            {open && (
                <MobileMenu
                    currentPath={currentPath}
                    onNavigate={() => setOpen(false)}
                />
            )}
        </header>
    );
}
