import AdminLayout from '@/Layouts/AdminLayout';
import { Head } from '@inertiajs/react';

function StatCard({ label, value }) {
    return (
        <div className="rounded-2xl bg-white p-5 shadow-sm">
            <div className="text-sm text-slate-500">{label}</div>
            <div className="mt-2 text-3xl font-semibold text-slate-900">{value}</div>
        </div>
    );
}

export default function Dashboard({ stats, topItems, recentTransactions }) {
    return (
        <AdminLayout title="Dashboard">
            <Head title="Dashboard" />

            <div className="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                <StatCard label="Members" value={stats.members} />
                <StatCard label="Points Issued" value={stats.points_issued} />
                <StatCard label="Points Redeemed" value={stats.points_redeemed} />
                <StatCard label="Pending Redemptions" value={stats.pending_redemptions} />
            </div>

            <div className="mt-6 grid gap-6 xl:grid-cols-2">
                <section className="rounded-2xl bg-white p-5 shadow-sm">
                    <h2 className="text-lg font-semibold">Top Sale Items</h2>
                    <ul className="mt-4 space-y-3">
                        {topItems.length === 0 && (
                            <li className="text-sm text-slate-500">No top sale items yet.</li>
                        )}
                        {topItems.map((item) => (
                            <li key={item.id} className="flex items-center justify-between text-sm">
                                <span>{item.name}</span>
                                <span className="font-medium">{Number(item.price).toLocaleString()}</span>
                            </li>
                        ))}
                    </ul>
                </section>

                <section className="rounded-2xl bg-white p-5 shadow-sm">
                    <h2 className="text-lg font-semibold">Recent Transactions</h2>
                    <ul className="mt-4 space-y-3">
                        {recentTransactions.length === 0 && (
                            <li className="text-sm text-slate-500">No transactions yet.</li>
                        )}
                        {recentTransactions.map((tx) => (
                            <li key={tx.id} className="flex items-center justify-between text-sm">
                                <div>
                                    <div className="font-medium">{tx.user?.name}</div>
                                    <div className="text-slate-500">
                                        {tx.type} · {tx.staff?.name || 'system'}
                                    </div>
                                </div>
                                <span className={tx.type === 'earn' ? 'text-emerald-600' : 'text-rose-600'}>
                                    {tx.type === 'earn' ? '+' : '-'}
                                    {tx.points}
                                </span>
                            </li>
                        ))}
                    </ul>
                </section>
            </div>
        </AdminLayout>
    );
}
