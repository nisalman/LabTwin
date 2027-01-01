/** Phosphor icons, regular weight. Import here what the interface uses. */
import add from '@phosphor-icons/core/regular/plus.svg?raw';
import arrowBack from '@phosphor-icons/core/regular/arrow-left.svg?raw';
import backup from '@phosphor-icons/core/regular/database.svg?raw';
import barcode from '@phosphor-icons/core/regular/barcode.svg?raw';
import building from '@phosphor-icons/core/regular/buildings.svg?raw';
import calendar from '@phosphor-icons/core/regular/calendar-dots.svg?raw';
import check from '@phosphor-icons/core/regular/check.svg?raw';
import close from '@phosphor-icons/core/regular/x.svg?raw';
import darkMode from '@phosphor-icons/core/regular/moon.svg?raw';
import deleteIcon from '@phosphor-icons/core/regular/trash.svg?raw';
import download from '@phosphor-icons/core/regular/download-simple.svg?raw';
import dropDown from '@phosphor-icons/core/regular/caret-down.svg?raw';
import edit from '@phosphor-icons/core/regular/pencil-simple.svg?raw';
import error from '@phosphor-icons/core/regular/warning-circle.svg?raw';
import external from '@phosphor-icons/core/regular/arrow-square-out.svg?raw';
import imprint from '@phosphor-icons/core/regular/scales.svg?raw';
import instrument from '@phosphor-icons/core/regular/microscope.svg?raw';
import lightMode from '@phosphor-icons/core/regular/sun.svg?raw';
import location from '@phosphor-icons/core/regular/map-pin.svg?raw';
import logout from '@phosphor-icons/core/regular/sign-out.svg?raw';
import menu from '@phosphor-icons/core/regular/list.svg?raw';
import move from '@phosphor-icons/core/regular/map-pin-area.svg?raw';
import next from '@phosphor-icons/core/regular/caret-right.svg?raw';
import overview from '@phosphor-icons/core/regular/squares-four.svg?raw';
import palette from '@phosphor-icons/core/regular/palette.svg?raw';
import person from '@phosphor-icons/core/regular/user.svg?raw';
import photo from '@phosphor-icons/core/regular/camera.svg?raw';
import prev from '@phosphor-icons/core/regular/caret-left.svg?raw';
import print from '@phosphor-icons/core/regular/printer.svg?raw';
import room from '@phosphor-icons/core/regular/door.svg?raw';
import search from '@phosphor-icons/core/regular/magnifying-glass.svg?raw';
import security from '@phosphor-icons/core/regular/shield-check.svg?raw';
import sidebar from '@phosphor-icons/core/regular/sidebar-simple.svg?raw';
import systemMode from '@phosphor-icons/core/regular/monitor.svg?raw';
import users from '@phosphor-icons/core/regular/users.svg?raw';
import visibility from '@phosphor-icons/core/regular/eye.svg?raw';
import visibilityOff from '@phosphor-icons/core/regular/eye-slash.svg?raw';

export const icons = {
    add, arrowBack, backup, barcode, building, calendar, check, close, darkMode, delete: deleteIcon, download,
    dropDown, edit, error, external, imprint, instrument, lightMode, location, logout, menu, move, next, overview,
    palette, person, photo, prev, print, room, search, security, sidebar, systemMode, users, visibility,
    visibilityOff,
};

export type IconName = keyof typeof icons;
