import AdminLayout from '@/Layouts/AdminLayout';
import PrimaryButton from '@/Components/PrimaryButton';
import { Head, router } from '@inertiajs/react';

export default function Index({ transactions, redemptions, filters }) {
    return (
        <AdminLayout title="Transactions">
            <Head title="Transactions" />

            <div className="mb-4 flex gap-2">
                {['', 'earn', 'redeem'].map((type) => (
                    <button
                        key={type || 'all'}
                        type="button"
                        onClick={() => router.get(route('admin.transactions.index'), type ? { type } : {})}
                        className={`rounded-full px-3 py-1.5 text-sm ${
                            (filters.type || '') === type
                                ? 'bg-slate-900 text-white'
                                : 'bg-white text-slate-700 shadow-sm'
                        }`}
                    >
                        {type || 'all'}
                    </button>
                ))}
            </div>

            <div className="grid gap-6 xl:grid-cols-2">
                <section className="rounded-2xl bg-white p-5 shadow-sm">
                    <h2 className="text-lg font-semibold">Point ledger</h2>
                    <ul className="mt-4 divide-y">
                        {transactions.data.map((tx) => (
                            <li key={tx.id} className="flex items-center justify-between py-3 text-sm">
                                <div>
                                    <div className="font-medium">{tx.user?.name}</div>
                                    <div className="text-slate-500">
                                        {tx.type}
                                        {tx.bill_amount ? ` · bill ${Number(tx.bill_amount).toLocaleString()}` : ''}
                                        {tx.reward?.title ? ` · ${tx.reward.title}` : ''}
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

                <section className="rounded-2xl bg-white p-5 shadow-sm">
                    <h2 className="text-lg font-semibold">Redemptions</h2>
                    <ul className="mt-4 divide-y">
                        {redemptions.data.map((item) => (
                            <li key={item.id} className="flex items-center justify-between gap-3 py-3 text-sm">
                                <div>
                                    <div className="font-medium">{item.user?.name}</div>
                                    <div className="text-slate-500">
                                        {item.reward?.title} · {item.points_spent} pts · {item.status}
                                    </div>
                                </div>
                                {item.status === 'pending' && (
                                    <PrimaryButton
                                        onClick={() =>
                                            router.post(route('admin.redemptions.fulfill', item.id))
                                        }
                                    >
                                        Fulfill
                                    </PrimaryButton>
                                )}
                            </li>
                        ))}
                    </ul>
                </section>
            </div>
        </AdminLayout>
    );
}
