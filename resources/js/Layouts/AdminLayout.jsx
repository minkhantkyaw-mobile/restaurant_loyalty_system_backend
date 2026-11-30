import { Link, usePage } from '@inertiajs/react';

const nav = [
    { href: 'admin.dashboard', label: 'Dashboard' },
    { href: 'admin.members.index', label: 'Members' },
    { href: 'admin.menu-items.index', label: 'Menu' },
    { href: 'admin.categories.index', label: 'Categories' },
    { href: 'admin.rewards.index', label: 'Rewards' },
    { href: 'admin.tables.index', label: 'Tables' },
    { href: 'admin.banners.index', label: 'Banners' },
    { href: 'admin.transactions.index', label: 'Transactions' },
    { href: 'admin.settings.edit', label: 'Settings' },
];

export default function AdminLayout({ title, children }) {
    const { auth, flash } = usePage().props;

    return (
        <div className="min-h-screen bg-slate-100 text-slate-900">
            <div className="flex min-h-screen">
                <aside className="hidden w-64 shrink-0 bg-slate-900 text-white lg:block">
                    <div className="border-b border-slate-700 px-6 py-5">
                        <div className="text-lg font-semibold tracking-tight">
                            Restaurant Points
                        </div>
                        <div className="mt-1 text-xs text-slate-400">Admin Dashboard</div>
                    </div>
                    <nav className="space-y-1 px-3 py-4">
                        {nav.map((item) => {
                            const active = route().current(item.href.replace(/\.index$|\.edit$/, '*')) || route().current(item.href);
                            return (
                                <Link
                                    key={item.href}
                                    href={route(item.href)}
                                    className={`block rounded-lg px-3 py-2 text-sm transition ${
                                        active
                                            ? 'bg-emerald-600 text-white'
                                            : 'text-slate-300 hover:bg-slate-800 hover:text-white'
                                    }`}
                                >
                                    {item.label}
                                </Link>
                            );
                        })}
                    </nav>
                </aside>

                <div className="flex min-w-0 flex-1 flex-col">
                    <header className="flex items-center justify-between border-b border-slate-200 bg-white px-4 py-4 sm:px-6">
                        <div>
                            <h1 className="text-xl font-semibold">{title}</h1>
                            <p className="text-sm text-slate-500 lg:hidden">
                                Use desktop for full sidebar navigation
                            </p>
                        </div>
                        <div className="flex items-center gap-4">
                            <span className="text-sm text-slate-600">{auth.user?.name}</span>
                            <Link
                                href={route('logout')}
                                method="post"
                                as="button"
                                className="rounded-lg bg-slate-900 px-3 py-2 text-sm text-white"
                            >
                                Log out
                            </Link>
                        </div>
                    </header>

                    <main className="flex-1 p-4 sm:p-6">
                        {flash?.success && (
                            <div className="mb-4 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                                {flash.success}
                            </div>
                        )}
                        <div className="mb-4 flex flex-wrap gap-2 lg:hidden">
                            {nav.map((item) => (
                                <Link
                                    key={item.href}
                                    href={route(item.href)}
                                    className="rounded-full bg-white px-3 py-1.5 text-xs font-medium text-slate-700 shadow-sm"
                                >
                                    {item.label}
                                </Link>
                            ))}
                        </div>
                        {children}
                    </main>
                </div>
            </div>
        </div>
    );
}
