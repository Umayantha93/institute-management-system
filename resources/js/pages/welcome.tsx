import { Head, Link, usePage } from '@inertiajs/react';

export default function Welcome() {
    const { auth } = usePage().props;

    return (
        <>
            <Head title="Rosterly" />
            <div className="flex min-h-svh flex-col bg-[#f6f8fc] text-slate-900">
                <header className="flex items-center justify-between px-8 py-5">
                    <div className="flex items-center gap-2">
                        <div className="flex size-8 items-center justify-center rounded-lg bg-blue-600 text-sm font-bold text-white">
                            R
                        </div>
                        <span className="text-lg font-semibold">Rosterly</span>
                    </div>
                    {auth.user ? (
                        <Link
                            href="/dashboard"
                            className="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white"
                        >
                            Open workspace
                        </Link>
                    ) : (
                        <Link
                            href="/login"
                            className="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white"
                        >
                            Log in
                        </Link>
                    )}
                </header>
                <main className="mx-auto flex w-full max-w-4xl flex-1 flex-col justify-center px-8 pb-16">
                    <p className="text-sm font-medium text-blue-700">
                        Tuition management for Sri Lanka
                    </p>
                    <h1 className="mt-3 max-w-2xl text-4xl font-semibold tracking-tight">
                        Register students, scan class cards, collect fees, and
                        notify parents.
                    </h1>
                    <p className="mt-4 max-w-2xl text-slate-600">
                        Parent name and mobile number are required at
                        registration so the institute can send an SMS or
                        WhatsApp link when a payment is posted.
                    </p>
                    <div className="mt-8 grid gap-3 text-sm text-slate-600 md:grid-cols-3">
                        <div className="rounded-xl border border-slate-200 bg-white p-4">
                            Institute admin: tharindu.w@apex.lk
                        </div>
                        <div className="rounded-xl border border-slate-200 bg-white p-4">
                            Teacher: kasun@apex.lk
                        </div>
                        <div className="rounded-xl border border-slate-200 bg-white p-4">
                            Platform: tharindu@rosterly.lk
                        </div>
                    </div>
                    <p className="mt-3 text-sm text-slate-500">
                        Password for demo accounts: password
                    </p>
                </main>
            </div>
        </>
    );
}
