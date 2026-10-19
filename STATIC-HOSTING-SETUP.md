# Eagle Store — static hosting preparation

This branch prepares the existing Arabic RTL storefront for static hosting without changing the current `main` website files or WordPress pages.

## Files added or changed
- `site/index.html`: copy of the original `index.html` design for deployment, with the existing banner loaded from the repository's raw asset URL.
- `.github/workflows/deploy-pages.yml`: deploys the `site/` folder to GitHub Pages only after this change reaches `main` (or when manually run).
- `supabase/functions/next-whatsapp/index.ts`: allows the GitHub Pages origin in addition to the existing Netlify origin.

## Before launch
1. Enable GitHub Pages with **GitHub Actions** as its source in repository Settings → Pages.
2. Deploy the updated `next-whatsapp` Supabase Edge Function from this file to the existing Supabase project. Updating the source file in GitHub alone does not deploy the function.
3. Run a real test order from the final Pages URL and confirm it opens WhatsApp with the correct order details.
4. Keep the current WordPress pages unchanged; link to the static storefront only after reviewing the deployed preview.

No WordPress page is published or replaced by this branch.
