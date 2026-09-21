(() => {
	const SELECTOR = ".bea-animated-brands-grid";
	const DEFAULTS = {
		visibleDesktop: 8,
		visibleTablet: 6,
		visibleMobile: 4,
		columnsDesktop: 4,
		columnsTablet: 3,
		columnsMobile: 2,
		rowsDesktop: 2,
		rowsTablet: 2,
		rowsMobile: 2,
		swapInterval: 2000,
		fadeDuration: 500,
		swapOrder: "random",
		pauseOutsideViewport: true,
	};

	const getBreakpoint = () => {
		if (window.innerWidth <= 767) {
			return "mobile";
		}

		if (window.innerWidth <= 1024) {
			return "tablet";
		}

		return "desktop";
	};

	const parseInteger = (value, fallback) => {
		const parsed = Number.parseInt(value, 10);
		return Number.isFinite(parsed) ? parsed : fallback;
	};

	const getContainers = (scope) => {
		if (!scope) {
			return [];
		}

		if (scope.matches && scope.matches(SELECTOR)) {
			return [scope];
		}

		return Array.from(scope.querySelectorAll(SELECTOR));
	};

	const swapNodes = (firstNode, secondNode) => {
		const firstParent = firstNode.parentNode;
		const secondParent = secondNode.parentNode;

		if (!firstParent || !secondParent) {
			return;
		}

		const firstPlaceholder = document.createElement("div");
		const secondPlaceholder = document.createElement("div");

		firstParent.replaceChild(firstPlaceholder, firstNode);
		secondParent.replaceChild(secondPlaceholder, secondNode);

		firstParent.replaceChild(secondNode, firstPlaceholder);
		secondParent.replaceChild(firstNode, secondPlaceholder);
	};

	const initializeContainer = (container) => {
		if (container.dataset.brontoInitialized === "yes") {
			return;
		}

		const state = {
			animationCompletions: [],
			intervalId: null,
			isIntersecting: !container.dataset.pauseOutsideViewport,
			motionQuery:
				typeof window.matchMedia === "function"
					? window.matchMedia("(prefers-reduced-motion: reduce)")
					: null,
			observer: null,
			visibleCursor: 0,
			hiddenCursor: 0,
		};

		const getItems = () =>
			Array.from(container.querySelectorAll(".bea-animated-brands-grid__item"));

		if (!getItems().length) {
			container.dataset.brontoInitialized = "yes";
			return;
		}

		const config = {
			visibleDesktop: Math.max(
				1,
				parseInteger(container.dataset.visibleDesktop, DEFAULTS.visibleDesktop),
			),
			visibleTablet: Math.max(
				1,
				parseInteger(container.dataset.visibleTablet, DEFAULTS.visibleTablet),
			),
			visibleMobile: Math.max(
				1,
				parseInteger(container.dataset.visibleMobile, DEFAULTS.visibleMobile),
			),
			columnsDesktop: Math.max(
				1,
				parseInteger(container.dataset.columnsDesktop, DEFAULTS.columnsDesktop),
			),
			columnsTablet: Math.max(
				1,
				parseInteger(container.dataset.columnsTablet, DEFAULTS.columnsTablet),
			),
			columnsMobile: Math.max(
				1,
				parseInteger(container.dataset.columnsMobile, DEFAULTS.columnsMobile),
			),
			rowsDesktop: Math.max(
				1,
				parseInteger(container.dataset.rowsDesktop, DEFAULTS.rowsDesktop),
			),
			rowsTablet: Math.max(
				1,
				parseInteger(container.dataset.rowsTablet, DEFAULTS.rowsTablet),
			),
			rowsMobile: Math.max(
				1,
				parseInteger(container.dataset.rowsMobile, DEFAULTS.rowsMobile),
			),
			swapInterval: Math.max(
				500,
				parseInteger(container.dataset.swapInterval, DEFAULTS.swapInterval),
			),
			fadeDuration: Math.max(
				100,
				parseInteger(container.dataset.fadeDuration, DEFAULTS.fadeDuration),
			),
			swapOrder:
				container.dataset.swapOrder === "sequential"
					? "sequential"
					: DEFAULTS.swapOrder,
			pauseOutsideViewport: container.dataset.pauseOutsideViewport !== "no",
		};

		const getVisibleTarget = () => {
			let configuredVisible = config.visibleDesktop;
			let capacity = config.columnsDesktop * config.rowsDesktop;

			switch (getBreakpoint()) {
				case "mobile":
					configuredVisible = config.visibleMobile;
					capacity = config.columnsMobile * config.rowsMobile;
					break;
				case "tablet":
					configuredVisible = config.visibleTablet;
					capacity = config.columnsTablet * config.rowsTablet;
					break;
				case "desktop":
				default:
					break;
			}

			return Math.min(getItems().length, configuredVisible, Math.max(1, capacity));
		};

		const isHidden = (item) => item.classList.contains("is-hidden");
		const isTransitioning = (item) => item.dataset.transitioning === "yes";
		const prefersReducedMotion = () =>
			state.motionQuery && state.motionQuery.matches;

		const hideImmediately = (item) => {
			item.classList.remove("is-fading-in", "is-fading-out");
			item.classList.add("is-hidden");
			item.dataset.transitioning = "no";
		};

		const showImmediately = (item) => {
			item.classList.remove("is-hidden", "is-fading-in", "is-fading-out");
			item.dataset.transitioning = "no";
		};

		const getVisibleItems = () => getItems().filter((item) => !isHidden(item));
		const getHiddenItems = () => getItems().filter((item) => isHidden(item));

		const applyInitialVisibility = () => {
			const visibleTarget = getVisibleTarget();
			getItems().forEach((item, index) => {
				if (index < visibleTarget) {
					showImmediately(item);
				} else {
					hideImmediately(item);
				}
			});
		};

		const normalizeVisibleItems = () => {
			const visibleTarget = getVisibleTarget();
			const visibleItems = getVisibleItems();
			const hiddenItems = getHiddenItems();

			if (!visibleItems.length) {
				applyInitialVisibility();
				return;
			}

			if (visibleItems.length > visibleTarget) {
				visibleItems.slice(visibleTarget).forEach(hideImmediately);
			}

			if (visibleItems.length < visibleTarget) {
				hiddenItems
					.slice(0, visibleTarget - visibleItems.length)
					.forEach(showImmediately);
			}
		};

		const getCandidate = (collection, cursorKey) => {
			if (!collection.length) {
				return null;
			}

			if (config.swapOrder === "random") {
				return collection[Math.floor(Math.random() * collection.length)];
			}

			const candidate = collection[state[cursorKey] % collection.length];
			state[cursorKey] += 1;
			return candidate;
		};

		const completeAfterAnimation = (item, callback) => {
			let completed = false;
			let fallbackId = null;

			const complete = () => {
				if (completed) {
					return;
				}

				completed = true;
				item.removeEventListener("animationend", complete);
				if (fallbackId !== null) {
					window.clearTimeout(fallbackId);
				}
				state.animationCompletions = state.animationCompletions.filter(
					(pendingCompletion) => pendingCompletion !== complete,
				);
				callback();
			};

			state.animationCompletions.push(complete);
			item.addEventListener("animationend", complete);
			fallbackId = window.setTimeout(complete, config.fadeDuration + 100);
		};

		const completePendingAnimations = () => {
			while (state.animationCompletions.length) {
				state.animationCompletions[0]();
			}
		};

		const performSwap = () => {
			normalizeVisibleItems();

			const visibleTarget = getVisibleTarget();
			if (getItems().length <= visibleTarget) {
				return;
			}

			const visibleItems = getItems().filter(
				(item) => !isHidden(item) && !isTransitioning(item),
			);
			const hiddenItems = getItems().filter(
				(item) => isHidden(item) && !isTransitioning(item),
			);

			if (!visibleItems.length || !hiddenItems.length) {
				return;
			}

			const outgoingItem = getCandidate(visibleItems, "visibleCursor");
			const incomingItem = getCandidate(hiddenItems, "hiddenCursor");

			if (!outgoingItem || !incomingItem || outgoingItem === incomingItem) {
				return;
			}

			outgoingItem.dataset.transitioning = "yes";
			incomingItem.dataset.transitioning = "yes";
			outgoingItem.classList.add("is-fading-out");

			completeAfterAnimation(outgoingItem, () => {
				swapNodes(outgoingItem, incomingItem);
				outgoingItem.classList.remove("is-fading-out");
				hideImmediately(outgoingItem);
				showImmediately(incomingItem);
				incomingItem.dataset.transitioning = "yes";
				incomingItem.classList.add("is-fading-in");

				completeAfterAnimation(incomingItem, () => {
					incomingItem.classList.remove("is-fading-in");
					incomingItem.dataset.transitioning = "no";
				});
			});
		};

		const stopRotation = () => {
			if (state.intervalId) {
				window.clearInterval(state.intervalId);
				state.intervalId = null;
			}
		};

		const startRotation = () => {
			if (
				state.intervalId ||
				prefersReducedMotion() ||
				(config.pauseOutsideViewport && state.observer && !state.isIntersecting) ||
				getItems().length <= getVisibleTarget()
			) {
				return;
			}

			state.intervalId = window.setInterval(performSwap, config.swapInterval);
		};

		const handleMotionPreferenceChange = () => {
			if (prefersReducedMotion()) {
				stopRotation();
				completePendingAnimations();
				return;
			}

			startRotation();
		};

		const handleResize = () => {
			stopRotation();
			completePendingAnimations();
			normalizeVisibleItems();
			startRotation();
		};

		applyInitialVisibility();
		container.style.setProperty(
			"--bea-fade-duration",
			`${config.fadeDuration}ms`,
		);
		window.addEventListener("resize", handleResize, { passive: true });
		if (state.motionQuery) {
			if (typeof state.motionQuery.addEventListener === "function") {
				state.motionQuery.addEventListener("change", handleMotionPreferenceChange);
			} else if (typeof state.motionQuery.addListener === "function") {
				state.motionQuery.addListener(handleMotionPreferenceChange);
			}
		}

		if (config.pauseOutsideViewport && "IntersectionObserver" in window) {
			state.observer = new IntersectionObserver(
				(entries) => {
					const [entry] = entries;
					if (!entry) {
						return;
					}

					state.isIntersecting = entry.isIntersecting;
					if (state.isIntersecting) {
						startRotation();
					} else {
						stopRotation();
					}
				},
				{ threshold: 0.1 },
			);

			state.observer.observe(container);
		} else {
			startRotation();
		}

		container.dataset.brontoInitialized = "yes";
	};

	const init = (scope = document) => {
		getContainers(scope).forEach(initializeContainer);
	};

	if (document.readyState === "loading") {
		document.addEventListener("DOMContentLoaded", () => init(document));
	} else {
		init(document);
	}

	if (window.elementorFrontend && window.elementorFrontend.hooks) {
		window.elementorFrontend.hooks.addAction(
			"frontend/element_ready/bronto_animated_brands_grid.default",
			($scope) => {
				init($scope[0] || $scope);
			},
		);
	}
})();
