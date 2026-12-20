-- Privacy notice for the database-driven CMS page:
-- https://old-cms.abdullah-alaswad.link/1/14806/body/content/0/Privacy_Notice/
-- Run once on the live 'framework' database (id 14806, language 1).
-- The body is plain HTML with inline styles so it survives CKEditor round-trips.
-- Re-run this after editing the _PRIVACY_* constants in language/en.php.

UPDATE `content`
SET `body` = '<div class="ab-privacy-policy">
<p><strong>Last updated: 20 December 2026</strong></p>
<p style="padding:12px 14px;background:#fff6e5;border-left:4px solid #d98600;">Demo notice: before this site is used outside the demo, the operator must replace every bracketed placeholder (controller identity, contact details and supervisory authority) with real information.</p>
<div style="padding:12px 14px;background:#fdeaea;border-left:4px solid #b00020;"><strong>Important: do not enter real or personal data</strong><br />Because this is a demo, please do not enter or submit any real, personal, private or confidential information - such as your real name, passwords, national ID numbers, bank or card details, medical information, or copies of official documents - through the forms on this site. Please use only fictional test data. Any information you enter may be visible to other visitors and is not protected.</div>
<p>This website is currently operated as a demo. This notice explains which data is processed when you visit it and which cookies or comparable storage technologies are used.</p>
<h2>1. Controller</h2>
<p>The controller responsible for data processing on this website is: [Operator name], [Street and number], [Postal code and city], [Country]. Contact: [E-mail address], [Telephone].</p>
<h2>2. Visiting the website (server log data)</h2>
<p>When you open this site, the web server / hosting provider automatically processes technical data transmitted by your browser: IP address, date and time of the request, requested page, referrer, browser type and version, operating system and amount of data transferred. This is necessary to deliver the site and to ensure its security and stability. Legal basis: Article 6(1)(f) GDPR (legitimate interest in operating a secure website). The hosting provider stores this information according to its retention policy; it is not combined with other data about you unless required by law.</p>
<h2>3. Cookies and comparable storage technologies (§ 25 TDDDG)</h2>
<p>The following storage technologies are used: PHPSESSID - a strictly necessary session cookie used to maintain your session (§ 25(2) TDDDG, no consent required); abdoun_privacy - stores your consent decision for one year so that the notice is not shown again (§ 25(2) TDDDG, strictly necessary to manage consent); abdoun_lang - remembers your language choice and is set only after you consent (§ 25(1) TDDDG, legal basis Article 6(1)(a) GDPR), stored for one year; l (admin area only) - remembers the interface language of authenticated administrators and is strictly necessary for the admin service you requested (§ 25(2) TDDDG). No analytics, advertising or third-party tracking cookies are used and no third-party social-media scripts are loaded. You can delete or block cookies in your browser settings at any time; blocking strictly necessary cookies may affect the function of the site.</p>
<h2>4. Forms and inquiries</h2>
<p>If you use contact, registration or other forms on this site, the data you enter is processed in order to handle your request and to communicate with you. Legal basis: Article 6(1)(b) GDPR (performance of a contract / pre-contractual steps) or Article 6(1)(a) GDPR (consent). Because this is a demo, please do not submit real or sensitive personal data. Data entered into the forms may be visible to other visitors and is not protected; do not use the forms for real inquiries.</p>
<h2>5. Recipients</h2>
<p>Data is processed by the hosting provider on our behalf. We do not sell data and we do not share it with advertising networks, analytics providers or other third parties. Data may be disclosed to public authorities where legally required.</p>
<h2>6. Retention periods</h2>
<p>Data is stored only as long as necessary for the purposes described above or as required by law. Session data is deleted when your session ends; the consent and language cookies expire after one year or when you delete them. Server log data is kept by the hosting provider for its short retention period.</p>
<h2>7. Your rights</h2>
<p>Under the GDPR you have the right to information (Art. 15), rectification (Art. 16), erasure (Art. 17), restriction of processing (Art. 18), data portability (Art. 20) and objection to processing based on legitimate interest (Art. 21). You may withdraw consent at any time with effect for the future (Art. 7(3)); this does not affect the lawfulness of processing before withdrawal. You also have the right to lodge a complaint with a data protection supervisory authority (Art. 77), in particular the authority competent for your place of residence or work: [Name and address of the competent supervisory authority]. To exercise your rights, contact the controller using the details in section 1.</p>
<h2>8. Changes to this notice</h2>
<p>This notice is updated when the processing of data or the legal requirements change. The current version is always available through the Privacy link in the footer.</p>
</div>
'
WHERE `id` = 14806;
