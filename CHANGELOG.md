# Changelog

## [1.10.1](https://github.com/Stephan-MC/laravel-pay/compare/v1.10.0...v1.10.1) (2026-12-26)


### Bug Fixes

* Addressed polimorphic issue with payments ([32ed001](https://github.com/Stephan-MC/laravel-pay/commit/32ed0015703ec36610ab040aca512dc488c84c4d))
* Little typo fixes ([5ad8910](https://github.com/Stephan-MC/laravel-pay/commit/5ad89107a901b3ebbd2005826d6583fb6f10f3b3))

## [1.10.0](https://github.com/Stephan-MC/laravel-pay/compare/v1.9.3...v1.10.0) (2026-12-15)


### Features

* Add missing MeSomb error exceptions and complete docblocks ([61d8f8b](https://github.com/Stephan-MC/laravel-pay/commit/61d8f8be3ec68b504c4919361b6a64a1a0f15b79))


### Bug Fixes

* Cast response to array in Collect::recordPayment ([4ab610a](https://github.com/Stephan-MC/laravel-pay/commit/4ab610a737f3c559ef3f1c2fca514a483487971a))

## [1.9.3](https://github.com/Stephan-MC/laravel-pay/compare/v1.9.2...v1.9.3) (2026-12-15)


### Bug Fixes

* Adjusted return types of some classes ([949238c](https://github.com/Stephan-MC/laravel-pay/commit/949238c48d1090c664b09ddf930160f080719b00))
* Logged custom mesomb responses ([47664cc](https://github.com/Stephan-MC/laravel-pay/commit/47664ccb493b7528ab5ffb38331e3f8196500f44))
* Removed unused $locale in url generation ([f1b8905](https://github.com/Stephan-MC/laravel-pay/commit/f1b89059d46c77511da69f890a76a234953898a1))


### Miscellaneous Chores

* Updated packages to ease development ([e70d670](https://github.com/Stephan-MC/laravel-pay/commit/e70d6702f580f5698774b67bd2f58f1110e1413e))

## [1.9.2](https://github.com/Stephan-MC/laravel-pay/compare/v1.9.1...v1.9.2) (2026-12-15)


### Bug Fixes

* Updated Mesomb host to point to new api ([1a85627](https://github.com/Stephan-MC/laravel-pay/commit/1a85627697070d599d7afeecb9382b3cf09ebc2a))

## [1.9.1](https://github.com/Stephan-MC/laravel-pay/compare/v1.9.0...v1.9.1) (2026-12-15)


### Bug Fixes

* Removed tighly-coupled enum columns in Mesomb ([1f6543d](https://github.com/Stephan-MC/laravel-pay/commit/1f6543d3f42bafdec240bb73a630b964761cb6e0))
* Removed unused $this-&gt;generateUrl form Collect/Deposit ([c67bc13](https://github.com/Stephan-MC/laravel-pay/commit/c67bc13592a3d36f18b083f2171f81ea458f5555))

## [1.9.0](https://github.com/Stephan-MC/laravel-pay/compare/v1.8.0...v1.9.0) (2026-12-14)


### Features

* Mesomb now automatically detects mode and sends the currency conversion ([3ed10bc](https://github.com/Stephan-MC/laravel-pay/commit/3ed10bc396625717294d526163c78cd7b56426ac))

## [1.8.0](https://github.com/Stephan-MC/laravel-pay/compare/1.7.0...v1.8.0) (2026-12-14)


### Features

* Added release-please for auto-deployments ([5700eb4](https://github.com/Stephan-MC/laravel-pay/commit/5700eb492c22f3c4ba78e5df1c2f2989af3bcc6c))


### Miscellaneous Chores

* Changed package name ([21ef3bf](https://github.com/Stephan-MC/laravel-pay/commit/21ef3bfc865b6dc98775436a9efbf3a4d46530c4))
