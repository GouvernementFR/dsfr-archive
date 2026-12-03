<?php

// Do not preload a release's generated container or DSFR classes: their PHP names
// are shared by all releases, while their definitions are selected per request.
// OPcache's ordinary bytecode cache can remain enabled.
