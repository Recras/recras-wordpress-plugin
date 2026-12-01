<h1><?php esc_html_e('Documentation', 'recras'); ?></h1>


<h2><?php esc_html_e('Recras settings', 'recras'); ?></h2>
<dl>
    <dt><?php esc_html_e('Recras domain', 'recras');?></dt>
    <dd>If you log in to Recras at <code>https://mycompany.recras.com/</code> then your Recras domain is <code>mycompany.recras.com</code>.</dd>
    <dt><?php esc_html_e('Theme for Recras integrations', 'recras');?></dt>
    <dd>Which theme is used for book processes.
        <ol class="recrasOptionsList">
            <li>No theme - leaves it up to you to properly style it.
            <li>Basic theme - sets some default styling to make it look a bit nicer. You can still override everything with your own CSS.
            <li>Recras Blue - is a theme with blue accents
            <li>BP Green - is a theme with green accents
            <li>Reasonably Red - is a theme with red accents
        </ol>
    </dd>
    <dt><?php esc_html_e('Currency symbol', 'recras');?></dt>
    <dd>Used in prices such as € 100,00. Set to € (Euro) by default.</dd>
    <dt><?php esc_html_e('Decimal separator', 'recras');?></dt>
    <dd>Used in prices such as € 100,00. Set to , (comma) by default.</dd>
    <dt><?php esc_html_e('Use calendar widget for contact forms', 'recras');?></dt>
    <dd>By default, date pickers in contact forms use the browser's default date picker. If you want to be able to style the date picker, we have included a custom date picker in the plugin.<br>
        <strong>Note 1: </strong> we don't recommend using this function anymore. When we added a custom date picker in 2016, only Chrome had a native date picker; other browsers did not. Date pickers now work fine in all browsers, and the custom date picker doesn't look well on mobile.<br>
        <strong>Note 2:</strong> this setting only applies to standalone contact forms, which are deprecated. This does not apply to contact forms used in book processes.
    </dd>
</dl>


<hr>
<h2><?php esc_html_e('Packages', 'recras'); ?></h2>
<p>Packages can be added using the Recras/Package block (Gutenberg) or using the <span class="rDocsIcon dashicons dashicons-clipboard"></span> icon in the Classic Editor.</p>
<p>The following options are available:</p>
<ol class="recrasOptionsList">
    <li>Package - <strong>required</strong> what package to use
    <li>Property to show - <strong>required</strong> what property to show. This can be any of the following:<ol>
        <li>Description - the long description of this package
        <li>Duration - the duration of this package (i.e. time between start of first activity and end of last activity)
        <li>Image tag - the package image, if present.
        <li>Minimum number of persons - the minimum number of persons needed for this package
        <li>Price p.p. excl. VAT - the price per person, excluding VAT
        <li>Price p.p. incl. VAT - same as above, but including VAT
        <li>Programme - the programme as an HTML table. For styling purposes, the table has a <code>recras-programme</code> class. For multi-day programmes every <code>tr</code> starting on a new day has a <code>new-day</code> class
        <li>Starting location - the starting location name of this package
        <li>Title - the title (display name) of the package
        <li>Total price excl. VAT - shows the total price, excluding VAT
        <li>Total price incl. VAT - same as above, but including VAT
        <li>Relative image URL - gives the package image URL, if present. Any surrounding HTML/CSS, such as an <code>&lt;img&gt;</code> tag or <code>background-image</code> attribute will have to be written manually for maximum flexibility. If you just want to output the image, use "Image tag" instead. When using quotation marks, be sure to use different marks in the shortcode and the surrounding code, or the image will not show.
    </ol>
    <li>Start time - only visible when "Programme" is selected - determines the starting time of a package. If not set, it will default to 00:00
    <li>Show header? - only visible when "Programme" is selected - determines if the header should be shown. Enabled by default
</ol>


<hr>
<h2><?php esc_html_e('Book processes', 'recras'); ?></h2>
<p>Book processes can be added using the Recras/Book process block (Gutenberg) or using the <span class="rDocsIcon dashicons dashicons-editor-ul"></span> icon in the Classic Editor.</p>
<p>The following option is always available:</p>
<ol class="recrasOptionsList">
    <li>Book process - <strong>required</strong> what process to use
</ol>
<p>Depending on the first widget in the book process, other options may be available:</p>
<ol class="recrasOptionsList">
    <li>When the first widget is "Package selection", it is possible to pre-fill a package. For this, you need to enter the ID of the package, which you can find as the first column on the packages list in your Recras. When you've done this, it will also be possible to hide this first widget.
    <li>When the first widget is "Voucher", it is possible to pre-fill a voucher template and quantity. You will need to enter the ID of the voucher template, which you can find in the address bar of your browser when editing a voucher template. (i.e. if it says <code>https://<?= \Recras\Settings::getInstance(); ?>/v2/vouchertemplates/42</code> you will need to enter <kbd>42</kbd> here). When you've chosen a voucher template, it will also be possible to pre-fill a quantity and hide this widget.
</ol>


<hr>
<h2><?php esc_html_e('Contact forms', 'recras'); ?></h2>
<p>Contact forms can be integrated using a book process.</p>

<hr>
<h2><?php esc_html_e('Products', 'recras'); ?></h2>
<p>Products can be added using the Recras/Product block (Gutenberg) or using the <span class="rDocsIcon dashicons dashicons-cart"></span> icon in the Classic Editor.</p>
<p>The following options are available:</p>
<ol class="recrasOptionsList">
    <li>Product - <strong>required</strong> what product to use
    <li>Property to show - <strong>required</strong> what property to show. This can be any of the following:<ol>
        <li>Description (long) - the long description of this product
        <li>Description (short) - the short description of this product
        <li>Duration - the duration of this product
        <li>Image tag - the product image, if present.
        <li>Image URL - gives the product image URL, if present. Any surrounding HTML/CSS, such as an <code>&lt;img&gt;</code> tag or <code>background-image</code> attribute will have to be written manually for maximum flexibility. If you just want to output the image, use "Image tag" instead. When using quotation marks, be sure to use different marks in the shortcode and the surrounding code, or the image will not show.
        <li>Minimum amount - the minimum amount needed for this product
        <li>Price (incl. VAT) - the product price, including VAT
        <li>Title - the title (display name) of the product
    </ol>
</ol>

<hr>
<h2><?php esc_html_e('Voucher info', 'recras'); ?></h2>
<p>Voucher info can be integrated using the Recras/Voucher info block (Gutenberg) or using the <span class="rDocsIcon dashicons dashicons-money"></span> icon in the Classic Editor.</p>
<p>The following options are available:</p>
<ol class="recrasOptionsList">
    <li>Voucher template - what voucher template to show the info of
	<li>Property to show - <strong>required</strong> what property to show. This can be any of the following:<ol>
        <li>Name
        <li>Price
        <li>Validity (number of days, or date)
    </ol>
</ol>

<hr>
<h2><?php esc_html_e('Voucher sales', 'recras'); ?></h2>
<p>Voucher sales can be integrated using a book process.</p>
