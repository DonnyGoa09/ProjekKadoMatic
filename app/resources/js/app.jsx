import React, { useEffect, useRef, useState } from 'react';
import { createRoot } from 'react-dom/client';
import { createInertiaApp, Head, Link, useForm, usePage } from '@inertiajs/react';
import {
    ArrowDown, ArrowLeft, ArrowRight, ArrowUpRight, Cake, Check, ChevronDown, Gift,
    GraduationCap, HandHeart, Heart, Search, SlidersHorizontal, Sparkles, Users, Wallet, MessageCircle, Menu,
    ChevronLeft, ChevronRight, Pause, Play,
} from 'lucide-react';
import '../css/app.css';

const money = new Intl.NumberFormat('id-ID', {
    style: 'currency', currency: 'IDR', maximumFractionDigits: 0,
});
const rupiah = (amount) => money.format(amount);
const steps = ['Momen', 'Penerima', 'Anggaran'];
const occasionIcons = { 'ulang-tahun': Cake, wisuda: GraduationCap, 'terima-kasih': HandHeart, anniversary: Heart };
const budgets = [
    { label: 'Di bawah Rp75 ribu', min: '0', max: '75000' },
    { label: 'Rp75–150 ribu', min: '75000', max: '150000' },
    { label: 'Rp150–300 ribu', min: '150000', max: '300000' },
];

function Brand() {
    return <Link href="/" className="brand"><span className="brand-icon"><Gift aria-hidden="true" size={20} /></span>KadoMatic</Link>;
}

const primaryLinks = [['/', 'Beranda'], ['/ide', 'Jelajah ide'], ['/upgrade', 'Konsultasi hadiah']];
const infoLinks = [['/tentang-kami', 'Tentang kami'], ['/panduan', 'Panduan']];

function NavigationLinks({ links, className = 'nav-link' }) {
    return links.map(([href, label]) => <a className={className} href={href} key={href}>{label}</a>);
}

function Layout({ title, description = 'Temukan hadiah sesuai momen, penerima, dan anggaran di KadoMatic.', canonical, image, seo, robots = 'index,follow', children }) {
    return <>
        <Head title={title}>
            {description && <meta head-key="description" name="description" content={description} />}
            {canonical && <link head-key="canonical" rel="canonical" href={canonical} />}
            <meta head-key="robots" name="robots" content={robots} />
            {canonical && <meta head-key="og-type" property="og:type" content="product" />}
            {canonical && <meta head-key="og-site-name" property="og:site_name" content="KadoMatic" />}
            {canonical && <meta head-key="og-url" property="og:url" content={canonical} />}
            {canonical && <meta head-key="og-title" property="og:title" content={title + ' · KadoMatic'} />}
            {description && <meta head-key="og-description" property="og:description" content={description} />}
            {seo?.price && <meta head-key="product-price" property="product:price:amount" content={seo.price} />}
            {seo?.currency && <meta head-key="product-currency" property="product:price:currency" content={seo.currency} />}
            {image && <meta head-key="og-image" property="og:image" content={image} />}
            {image && <meta head-key="og-image-alt" property="og:image:alt" content={'Foto ' + title} />}
            {canonical && <meta head-key="twitter-card" name="twitter:card" content="summary_large_image" />}
            {canonical && <meta head-key="twitter-title" name="twitter:title" content={title + ' · KadoMatic'} />}
            {description && <meta head-key="twitter-description" name="twitter:description" content={description} />}
            {image && <meta head-key="twitter-image" name="twitter:image" content={image} />}
        </Head>
        <a className="skip-link" href="#konten">Langsung ke konten</a>
        <header className="top">
            <nav className="wrap nav" aria-label="Navigasi utama">
                <Brand />
                <div className="nav-links"><NavigationLinks links={primaryLinks.slice(1)} /></div>
                <a className="button button-nav" href="/#cari">Cari kado <ArrowUpRight aria-hidden="true" size={17} /></a>
                <details className="site-menu">
                    <summary><span className="desktop-menu-label">Info <ChevronDown aria-hidden="true" size={16} /></span><span className="mobile-menu-label"><Menu aria-hidden="true" size={20} /> Menu</span></summary>
                    <div className="site-menu-links"><div className="menu-primary"><NavigationLinks links={primaryLinks} /></div><NavigationLinks links={infoLinks} /></div>
                </details>
            </nav>
        </header>
        <main id="konten" tabIndex={-1}>{children}</main>
        <footer className="site-footer">
            <div className="wrap footer">
                <div className="footer-brand"><Brand /><p className="footer-summary">Temukan inspirasi hadiah sesuai momen, penerima, dan anggaranmu.</p></div>
                <nav className="footer-links" aria-label="Navigasi footer">
                    <a href="/">Beranda <ArrowUpRight aria-hidden="true" size={16} /></a>
                    <a href="/ide">Jelajahi ide <ArrowUpRight aria-hidden="true" size={16} /></a>
                    <a href="/#cari">Cari rekomendasi <ArrowUpRight aria-hidden="true" size={16} /></a>
                    <a href="/tentang-kami">Tentang kami <ArrowUpRight aria-hidden="true" size={16} /></a>
                    <a href="/panduan">Panduan <ArrowUpRight aria-hidden="true" size={16} /></a>
                    <a href="/upgrade">Konsultasi hadiah <ArrowUpRight aria-hidden="true" size={16} /></a>
                </nav>
                <p className="footer-disclosure">KadoMatic menyediakan rekomendasi hadiah. Ketersediaan dan transaksi produk ditangani langsung oleh toko mitra.</p>
            </div>
        </footer>
    </>;
}

function GiftPhoto({ slug, photoUrl, loading = 'lazy' }) {
    const sources = [...new Set([photoUrl, '/images/' + slug + '.webp', '/images/gift-guide.webp'].filter(Boolean))];
    const [sourceIndex, setSourceIndex] = useState(0);

    useEffect(() => setSourceIndex(0), [slug, photoUrl]);

    if (sourceIndex >= sources.length) {
        return <div className="gift-photo-fallback" role="img" aria-label="Foto produk tidak tersedia"><Gift aria-hidden="true" size={32} /></div>;
    }

    return <img className="gift-photo" src={sources[sourceIndex]} alt="" width="496" height="496" loading={loading} decoding="async"
        onError={() => setSourceIndex((index) => index + 1)} />;
}

function GiftCard({ slug, gift, query = '' }) {
    return <article className="gift-card">
        <Link className="gift-link" href={'/hadiah/' + slug + query}>
            <div className="card-photo"><GiftPhoto slug={slug} photoUrl={gift.photoUrl} /></div>
            <div className="gift-info">
                <div><h3>{gift.name}</h3><p>{rupiah(gift.price)} <small>harga referensi</small></p>
                    {gift.partner?.name && <p className="gift-partner">Dari {gift.partner.name}</p>}
                    {gift.stockStatus === 'unavailable' && <p className="gift-stock">Saat ini tidak tersedia</p>}
                </div>
                <span className="card-arrow"><ArrowUpRight aria-hidden="true" size={20} /></span>
            </div>
        </Link>
        {gift.score != null && <details className="match">
            <summary><span><Sparkles aria-hidden="true" size={16} /> {gift.score}/100 kecocokan</span><ChevronDown aria-hidden="true" size={17} /></summary>
            <dl className="match-breakdown">
                <div><dt>Momen</dt><dd>40/40</dd></div>
                <div><dt>Usia</dt><dd>30/30</dd></div>
                <div><dt>Anggaran</dt><dd>{gift.budgetScore}/30</dd></div>
            </dl>
            <p>Harga yang mendekati titik tengah rentang anggaran mendapat nilai lebih tinggi.</p>
        </details>}
    </article>;
}

function Catalog({ items, query }) {
    return <div className="cards">{Object.entries(items).map(([slug, gift]) => <GiftCard key={slug} slug={slug} gift={gift} query={query} />)}</div>;
}

function Finder({ occasions, recipients }) {
    const url = usePage().url;
    const query = new URLSearchParams(url.split('?')[1] ?? '');
    const form = useForm({
        occasion: query.get('occasion') ?? '',
        recipient: query.get('recipient') ?? '',
        min: query.get('min') ?? '50000',
        max: query.get('max') ?? '150000',
    });
    const [step, setStep] = useState(0);
    const [error, setError] = useState(null);
    const question = useRef(null);
    const moveFocus = useRef(false);
    const errorText = useRef(null);
    const field = step === 0 ? 'occasion' : 'recipient';
    const options = step === 0 ? occasions : recipients;

    useEffect(() => {
        if (moveFocus.current) {
            question.current?.focus();
            moveFocus.current = false;
        }
    }, [step]);

    useEffect(() => {
        if (error) errorText.current?.focus();
    }, [error]);

    function goTo(nextStep) {
        if (step !== nextStep) moveFocus.current = true;
        setStep(nextStep);
        setError(null);
    }

    function advance(event) {
        event.preventDefault();
        if (form.processing) return;
        if (step < 2) {
            if (!Object.hasOwn(options, form.data[field])) {
                setError({ field, text: 'Pilih satu opsi untuk melanjutkan.' });
                return;
            }
            goTo(step + 1);
            return;
        }
        if (Number(form.data.max) < Number(form.data.min)) {
            setError({ field: 'max', text: 'Anggaran maksimum harus sama dengan atau lebih besar dari minimum.' });
            return;
        }
        form.post('/rekomendasi', {
            preserveScroll: (page) => page.component === 'Home',
            onError: (errors) => {
                goTo(errors.occasion ? 0 : errors.recipient ? 1 : 2);
                const key = ['occasion', 'recipient', 'min', 'max'].find((name) => errors[name]);
                setError({ field: key, text: 'Periksa kembali pilihan atau rentang anggaranmu.' });
            },
        });
    }

    function update(name, value) {
        form.setData(name, value);
        setError(null);
    }

    return <section id="cari" className="finder" aria-labelledby="finder-heading">
        <aside className="finder-intro">
            <span className="finder-symbol"><Search aria-hidden="true" size={24} /></span>
            <h2 id="finder-heading">Mulai cari kado.</h2>
            <p>Sesuaikan rekomendasi untuk orang dan momen yang kamu pikirkan.</p>
        </aside>
        <form className="finder-form" onSubmit={advance} aria-busy={form.processing}>
            <ol className="steps" aria-label="Langkah pencarian">{steps.map((label, index) => <li key={label} aria-current={index === step ? 'step' : undefined} className={index < step ? 'is-done' : undefined}>
                <span className="step-number" aria-hidden="true">{index < step ? <Check size={13} /> : index + 1}</span><span>{label}</span>
            </li>)}</ol>
            {step < 2 ? <fieldset aria-describedby={error ? 'finder-error' : undefined}>
                <legend ref={question} tabIndex={-1}>{step === 0 ? 'Kado untuk momen apa?' : 'Siapa penerimanya?'}</legend>
                <div className="choices">{Object.entries(options).map(([value, label]) => {
                    const Icon = step === 0 ? occasionIcons[value] ?? Gift : Users;
                    return <label key={value} className="choice">
                        <Icon aria-hidden="true" size={19} />
                        <span>{label}</span>
                        <input type="radio" name={field} value={value} checked={form.data[field] === value} onChange={() => update(field, value)} />
                    </label>;
                })}</div>
            </fieldset> : <fieldset>
                <legend ref={question} tabIndex={-1}>Berapa anggaranmu?</legend>
                <div className="budget-fields">
                    {['min', 'max'].map((key) => <label key={key}>
                        {key === 'min' ? 'Minimum (Rp)' : 'Maksimum (Rp)'}
                        <input type="number" min="0" max="100000000" inputMode="numeric" required
                            aria-invalid={error?.field === key || undefined} aria-describedby={error?.field === key ? 'finder-error' : undefined}
                            value={form.data[key]} onChange={(event) => update(key, event.target.value)} />
                    </label>)}
                </div>
                <div className="presets" aria-label="Pilihan anggaran cepat">{budgets.map(({ label, min, max }) => <button
                    key={label} type="button" aria-pressed={form.data.min === min && form.data.max === max}
                    onClick={() => { form.setData({ ...form.data, min, max }); setError(null); }}>{label}</button>)}</div>
            </fieldset>}
            {error && <p id="finder-error" className="error" role="alert" tabIndex={-1} ref={errorText}>{error.text}</p>}
            <div className="form-actions">
                {step > 0 && <button type="button" className="text-button" onClick={() => goTo(step - 1)}><ArrowLeft aria-hidden="true" size={17} /> Kembali</button>}
                <button className="button button-primary" disabled={form.processing}>{form.processing ? 'Mencari…' : step === 2 ? 'Lihat rekomendasi' : 'Lanjut'} <ArrowRight aria-hidden="true" size={18} /></button>
            </div>
        </form>
    </section>;
}

function HeroShowcase({ featured = [] }) {
    const [active, setActive] = useState(0);
    const [paused, setPaused] = useState(false);
    const [hovered, setHovered] = useState(false);
    const [focused, setFocused] = useState(false);
    const [reducedMotion, setReducedMotion] = useState(() => typeof window !== 'undefined' && window.matchMedia('(prefers-reduced-motion: reduce)').matches);

    useEffect(() => {
        const preference = window.matchMedia('(prefers-reduced-motion: reduce)');
        const update = () => setReducedMotion(preference.matches);
        preference.addEventListener('change', update);
        return () => preference.removeEventListener('change', update);
    }, []);

    useEffect(() => {
        if (featured.length < 2 || paused || hovered || focused || reducedMotion) return;
        const timer = window.setInterval(() => {
            if (!document.hidden) setActive((index) => (index + 1) % featured.length);
        }, 5500);
        return () => window.clearInterval(timer);
    }, [featured.length, paused, hovered, focused, reducedMotion]);

    function move(direction) {
        setActive((index) => (index + direction + featured.length) % featured.length);
    }

    if (!featured.length) {
        return <div className="hero-media"><img src="/images/gift-guide.webp" alt="Kotak hadiah" width="1280" height="960" fetchPriority="high" /></div>;
    }

    return <div className="hero-showcase" role="region" aria-label="Produk pilihan UMKM" aria-roledescription="carousel"
        onMouseEnter={() => setHovered(true)} onMouseLeave={() => setHovered(false)}
        onFocusCapture={() => setFocused(true)} onBlurCapture={(event) => { if (!event.currentTarget.contains(event.relatedTarget)) setFocused(false); }}>
        <div className="hero-media">
            {featured.map((gift, index) => <Link key={gift.slug} href={'/hadiah/' + gift.slug}
                className={'hero-slide' + (index === active ? ' is-active' : '')} tabIndex={index === active ? 0 : -1} aria-hidden={index !== active}>
                <GiftPhoto slug={gift.slug} photoUrl={gift.photoUrl} loading={index === 0 ? 'eager' : 'lazy'} />
                <span className="hero-caption">
                    <span className="hero-caption-label">Pilihan UMKM</span>
                    <strong>{gift.name}</strong>
                    <span>{gift.partner?.name} · {rupiah(gift.price)}</span>
                </span>
            </Link>)}
        </div>
        {featured.length > 1 && <div className="hero-controls">
            <div className="hero-dots" aria-label="Pilih produk">
                {featured.map((gift, index) => <button key={gift.slug} type="button" aria-label={'Tampilkan ' + gift.name}
                    aria-pressed={active === index} onClick={() => setActive(index)} />)}
            </div>
            <div className="hero-control-buttons">
                <button type="button" aria-label="Produk sebelumnya" onClick={() => move(-1)}><ChevronLeft size={18} /></button>
                <button type="button" aria-label={paused || reducedMotion ? 'Putar otomatis' : 'Jeda otomatis'} disabled={reducedMotion}
                    onClick={() => setPaused(!paused)}>{paused || reducedMotion ? <Play size={16} /> : <Pause size={16} />}</button>
                <button type="button" aria-label="Produk berikutnya" onClick={() => move(1)}><ChevronRight size={18} /></button>
            </div>
        </div>}
    </div>;
}

function Home({ occasions, recipients, items, featured }) {
    return <Layout title="Temukan ide hadiah">
        <div className="wrap">
            <section className="hero">
                <div className="hero-copy">
                    <p className="eyebrow"><span></span> Panduan hadiah</p>
                    <h1>Temukan kado<br />yang <em>pas.</em></h1>
                    <p className="hero-description">Dari ulang tahun hingga ucapan terima kasih, cari ide hadiah sesuai momen, penerima, dan anggaranmu.</p>
                    <a className="button button-primary" href="#cari">Temukan kado <ArrowDown aria-hidden="true" size={19} /></a>
                </div>
                <HeroShowcase featured={featured} />
            </section>
            <Finder occasions={occasions} recipients={recipients} />
            <section id="ide" className="collection" aria-labelledby="catalog-heading">
                <div className="section-head">
                    <h2 id="catalog-heading">Ide hadiah pilihan</h2>
                    <p>Pilihan ide hadiah dari toko dan mitra lokal.</p>
                </div>
                <Catalog items={items} />
                <div className="collection-action"><a className="button button-outline" href="/ide">Jelajahi semua produk <ArrowRight aria-hidden="true" size={17} /></a></div>
            </section>
        </div>
    </Layout>;
}

function Ideas({ items, pagination }) {
    const page = pagination.currentPage;

    return <Layout title="Jelajahi semua ide hadiah" description="Jelajahi koleksi produk hadiah dari seluruh toko dan UMKM mitra KadoMatic." robots="index,follow">
        <section className="wrap ideas-page" aria-labelledby="ideas-title">
            <p className="eyebrow"><span></span> Katalog KadoMatic</p>
            <h1 id="ideas-title">Jelajahi ide hadiah.</h1>
            <p className="ideas-intro">Lihat produk yang ditampilkan oleh seluruh toko dan UMKM mitra. Pilih produk untuk melihat detail, ketersediaan, dan cara menghubungi tokonya.</p>
            <p className="ideas-count">Menampilkan {pagination.from ?? 0}–{pagination.to ?? 0} dari {pagination.total} produk</p>
            {Object.keys(items).length ? <Catalog items={items} /> : <div className="empty"><h2>Belum ada produk yang ditampilkan.</h2><p>Coba kembali lagi nanti.</p></div>}
            <nav className="pagination" aria-label="Halaman katalog">
                {pagination.previousPageUrl ? <a className="button button-outline" href={pagination.previousPageUrl}><ArrowLeft aria-hidden="true" size={17} /> Sebelumnya</a> : <span />}
                <span>Halaman {page} dari {pagination.lastPage}</span>
                {pagination.nextPageUrl ? <a className="button button-outline" href={pagination.nextPageUrl}>Berikutnya <ArrowRight aria-hidden="true" size={17} /></a> : <span />}
            </nav>
        </section>
    </Layout>;
}

function About({ partners }) {
    return <Layout title="Tentang KadoMatic">
        <section className="wrap info-page">
            <p className="eyebrow"><span></span> Profil platform</p>
            <h1>Tentang KadoMatic</h1>
            <p className="info-lead">KadoMatic membantu kamu menemukan ide hadiah berdasarkan momen, usia penerima, dan anggaran. Kami juga memperkenalkan produk hadiah dari UMKM mitra.</p>
            <div className="info-grid">
                <article><h2>Untuk pengguna</h2><p>Cari hadiah secara gratis, lihat detail produk, dan hubungi penjual jika ingin membeli. Tim KadoMatic juga menyediakan konsultasi hadiah berbayar.</p></article>
                <article><h2>Untuk UMKM</h2><p>Produk hadiah mitra dapat ditampilkan di katalog dan hasil rekomendasi. Pembeli melanjutkan pemesanan langsung ke toko mitra.</p></article>
                <article><h2>Cara kerja</h2><p>Pilih momen, kelompok usia, dan anggaran. KadoMatic mencocokkan pilihanmu dengan katalog hadiah yang tersedia.</p></article>
            </div>
            <div className="info-partners"><h2>Visi dan misi</h2>
                <p>Visi KadoMatic adalah menjadi tempat yang mudah digunakan untuk menemukan hadiah yang tepat. Misinya membantu pengguna menyaring ide hadiah dan membantu UMKM memperkenalkan produknya.</p>
            </div>
            <div className="info-partners"><h2>UMKM mitra</h2>
                {partners.length ? <ul>{partners.map((partner) => <li key={partner.name}>{partner.name} · {partner.productCount} produk</li>)}</ul> : <p>Belum ada mitra yang ditampilkan.</p>}
                <a className="text-button" href="/ide">Lihat katalog mitra <ArrowRight aria-hidden="true" size={17} /></a>
            </div>
            <div className="info-actions"><a className="button button-primary" href="/#cari">Cari kado gratis <ArrowRight aria-hidden="true" size={18} /></a><a className="button button-outline" href="/panduan">Baca panduan</a></div>
        </section>
    </Layout>;
}

const guideSections = [
    { title: 'Pengguna', steps: ['Buka Beranda dan pilih Cari kado.', 'Pilih momen, kelompok usia penerima, lalu masukkan rentang anggaran.', 'Lihat hasil atau jelajahi semua produk di Jelajah ide.', 'Buka detail hadiah dan hubungi toko mitra melalui WhatsApp jika ingin memesan.', 'Jika perlu bantuan memilih, buka Konsultasi hadiah dan chat admin.'] },
    { title: 'UMKM mitra', steps: ['Hubungi pengelola KadoMatic untuk menyampaikan informasi toko dan produk.', 'Siapkan nama produk, foto, deskripsi, harga, serta kontak WhatsApp toko.', 'Pengelola memasukkan produk yang disetujui ke katalog. Pemesanan dan pembayaran produk dilakukan melalui toko.'] },
    { title: 'Admin', steps: ['Buka halaman login admin dan masuk dengan akun yang memiliki hak akses.', 'Kelola produk, foto, mitra, kategori momen, dan kelompok usia dari dasbor.', 'Untuk konsultasi, terima chat pengguna, sampaikan cara pembayaran, lalu verifikasi pembayaran secara manual sebelum memberikan saran.'] },
];

function Guide() {
    return <Layout title="Panduan KadoMatic">
        <section className="wrap info-page">
            <p className="eyebrow"><span></span> Panduan penggunaan</p>
            <h1>Cara menggunakan KadoMatic</h1>
            <p className="info-lead">Ikuti langkah sesuai peranmu untuk mencari hadiah, menampilkan produk UMKM, atau mengelola katalog.</p>
            <div className="info-grid guide-grid">{guideSections.map(({ title, steps }) => <article key={title}>
                <h2>{title}</h2><ol>{steps.map((step) => <li key={step}>{step}</li>)}</ol>
            </article>)}</div>
            <div className="info-actions"><a className="button button-primary" href="/#cari">Mulai cari kado <ArrowRight aria-hidden="true" size={18} /></a><a className="button button-outline" href="/upgrade">Konsultasi hadiah</a></div>
        </section>
    </Layout>;
}

function Upgrade({ plans, whatsappNumber }) {
    const consultation = plans.find((plan) => plan.id === 'consultation');
    const [name, setName] = useState('');
    const [details, setDetails] = useState('');
    const message = consultation ? [
        'Halo Admin KadoMatic, saya ingin memesan konsultasi hadiah.',
        'Biaya konsultasi: ' + rupiah(consultation.price),
        'Nama: ' + name.trim(),
        'Kebutuhan: ' + details.trim(),
        'Mohon informasi pembayaran konsultasi.',
    ].join('\n') : '';
    const contactUrl = consultation && whatsappNumber && name.trim() && details.trim().length >= 10
        ? 'https://wa.me/' + whatsappNumber + '?text=' + encodeURIComponent(message)
        : null;

    return <Layout title="Konsultasi hadiah" description="Cari hadiah gratis atau konsultasikan kebutuhan hadiah dengan tim KadoMatic seharga Rp10.000." robots="index,follow">
        <section className="wrap upgrade-page" aria-labelledby="upgrade-title">
            <p className="eyebrow"><span></span> Layanan opsional</p>
            <h1 id="upgrade-title">Konsultasi hadiah</h1>
            <p className="upgrade-intro">Butuh bantuan memilih hadiah? Tim KadoMatic akan membahas kebutuhan penerima, momen, dan anggaranmu lalu memberi saran hadiah yang sesuai.</p>
            <div className="upgrade-grid">
                <article className="upgrade-plan"><span><strong>Rekomendasi dasar</strong><b>Gratis</b><span>Gunakan filter momen, usia, dan anggaran untuk melihat rekomendasi otomatis.</span><a className="text-button" href="/#cari">Cari kado gratis <ArrowRight aria-hidden="true" size={17} /></a></span></article>
                {consultation && <article className="upgrade-plan is-selected"><span><strong>{consultation.name}</strong><b>{rupiah(consultation.price)}</b><span>{consultation.description}</span></span></article>}
            </div>
            <form className="upgrade-form" onSubmit={(event) => event.preventDefault()}>
                <h2>Chat admin untuk konsultasi</h2>
                <p>Isi kebutuhanmu untuk menyiapkan pesan WhatsApp. Admin akan memberikan informasi pembayaran. Setelah pembayaran dikonfirmasi, tim membantu memilih hadiah melalui chat.</p>
                <label>Nama<input required maxLength="80" autoComplete="name" value={name} onChange={(event) => setName(event.target.value)} /></label>
                <label>Detail kebutuhan<textarea required minLength="10" maxLength="800" rows="5" placeholder="Contoh: hadiah wisuda untuk adik usia 22 tahun, suka membaca, anggaran sekitar Rp200.000." value={details} onChange={(event) => setDetails(event.target.value)} /></label>
                {contactUrl ? <a className="button button-whatsapp" href={contactUrl} target="_blank" rel="noopener noreferrer">
                    <MessageCircle aria-hidden="true" size={19} /> Lanjutkan ke WhatsApp admin <ArrowUpRight aria-hidden="true" size={17} />
                </a> : <button className="button button-whatsapp" type="button" disabled>
                    <MessageCircle aria-hidden="true" size={19} /> Lengkapi nama dan detail kebutuhan
                </button>}
                <p className="upgrade-note">Biaya Rp10.000 per konsultasi. Pembayaran dan konfirmasi dilakukan melalui admin. Pembelian produk dibayar langsung ke toko mitra.</p>
            </form>
        </section>
    </Layout>;
}

function Results({ items, summary, edit }) {
    const [occasion, recipient, min, max] = summary;
    const query = usePage().url.split('?')[1];
    const count = Object.keys(items).length;
    return <Layout title="Hasil rekomendasi" robots="noindex,follow">
        <section className="wrap results">
            <div className="results-header">
                <p className="eyebrow"><span></span> Rekomendasi hadiah</p>
                <h1>Hadiah yang cocok</h1>
                <div className="criteria">
                    <ul aria-label="Kriteria pencarian">
                        <li><Gift aria-hidden="true" size={17} /> {occasion}</li>
                        <li><Users aria-hidden="true" size={17} /> {recipient}</li>
                        <li><Wallet aria-hidden="true" size={17} /> {rupiah(min)} – {rupiah(max)}</li>
                    </ul>
                    <a className="button button-outline" href={edit}><SlidersHorizontal aria-hidden="true" size={16} /> Ubah kriteria</a>
                </div>
            </div>
            {count ? <div className="results-list"><h2>{count} ide hadiah</h2><Catalog items={items} query={query ? '?' + query : ''} /></div>
                : <div className="empty"><span className="finder-symbol"><Search aria-hidden="true" size={24} /></span>
                    <h2>Belum ada hadiah yang cocok.</h2><p>Coba perluas anggaran atau pilih momen lain.</p>
                    <a className="button button-primary" href={edit}>Ubah kriteria <ArrowRight aria-hidden="true" size={18} /></a>
                </div>}
        </section>
    </Layout>;
}

function Detail({ gift, occasions, recipients, whatsappUrl, seo }) {
    const url = usePage().url;
    const slug = gift.slug;
    const query = new URLSearchParams(url.split('?')[1] ?? '');
    const fromResults = ['occasion', 'recipient', 'min', 'max'].every((key) => query.has(key));
    const back = fromResults ? '/rekomendasi?' + query.toString() : '/#ide';

    return <Layout title={gift.name} description={seo.description} canonical={seo.canonical} image={seo.image} seo={seo}>
        <div className="wrap detail-page">
            <a className="text-button" href={back}><ArrowLeft aria-hidden="true" size={17} /> {fromResults ? 'Kembali ke rekomendasi' : 'Kembali ke ide hadiah'}</a>
            <article className="detail">
                <div className="detail-photo"><GiftPhoto slug={slug} photoUrl={gift.photoUrl} loading="eager" /></div>
                <div className="detail-info">
                    <p className="eyebrow"><span></span> Ide hadiah</p>
                    <h1>{gift.name}</h1>
                    <p className="detail-price">{rupiah(gift.price)} <small>harga referensi</small></p>
                    <p className={'stock-status stock-' + gift.stockStatus}>
                        {gift.stockStatus === 'available' ? 'Tersedia di toko' : gift.stockStatus === 'limited' ? 'Stok terbatas' : 'Hubungi toko untuk cek stok'}
                    </p>
                    <p className="detail-description">{gift.description}</p>
                    {gift.partner && <p className="detail-partner">Ditawarkan oleh <strong>{gift.partner.name}</strong></p>}
                    <dl className="detail-facts">
                        <div><dt><Gift aria-hidden="true" size={18} /> Momen yang cocok</dt><dd>{occasions.join(', ')}</dd></div>
                        <div><dt><Users aria-hidden="true" size={18} /> Kelompok usia</dt><dd>{recipients.join(', ')}</dd></div>
                    </dl>
                    {whatsappUrl ? <a className="button button-whatsapp" href={whatsappUrl} target="_blank" rel="noopener noreferrer sponsored">
                        <MessageCircle aria-hidden="true" size={19} /> Tanya stok & pesan via WhatsApp <ArrowUpRight aria-hidden="true" size={17} />
                    </a> : <p className="whatsapp-note">Nomor WhatsApp toko belum ditambahkan. Hubungi admin untuk informasi produk.</p>}
                </div>
            </article>
        </div>
    </Layout>;
}

function NotFound() {
    return <Layout title="Hadiah tidak ditemukan" description="Halaman hadiah yang dicari tidak tersedia." robots="noindex,nofollow">
        <section className="wrap empty not-found" aria-labelledby="not-found-title">
            <span className="finder-symbol"><Search aria-hidden="true" size={24} /></span>
            <h1 id="not-found-title">Hadiah ini belum tersedia.</h1>
            <p>Tautannya mungkin sudah berubah atau produknya tidak lagi ditampilkan.</p>
            <div className="not-found-actions">
                <a className="button button-primary" href="/#cari">Cari rekomendasi lain <ArrowRight aria-hidden="true" size={18} /></a>
                <a className="text-button" href="/#ide">Lihat ide hadiah <ArrowUpRight aria-hidden="true" size={17} /></a>
            </div>
        </section>
    </Layout>;
}

const pages = { Home, Results, Detail, Ideas, Upgrade, About, Guide, NotFound };

createInertiaApp({
    title: (title) => title + ' · KadoMatic',
    resolve: (name) => pages[name],
    setup({ el, App, props }) {
        createRoot(el).render(<App {...props} />);
    },
});
