<?php

/**
 * PHPCoord.
 *
 * @author Doug Wright
 */
declare(strict_types=1);

namespace PHPCoord\CoordinateReferenceSystem;

trait ProjectedConstantsChunk1
{
    /**
     * Abidjan 1987 / TM 5 NW
     * Extent: Côte d'Ivoire (Ivory Coast) - offshore.
     */
    public const EPSG_ABIDJAN_1987_TM_5_NW = 'urn:ogc:def:crs:EPSG::2165';

    /**
     * Abidjan 1987 / UTM zone 29N
     * Extent: Côte d'Ivoire (Ivory Coast) west of 6°W
     * Replaces Locodjo 65 / UTM 29N (EPSG code 2042).
     */
    public const EPSG_ABIDJAN_1987_UTM_ZONE_29N = 'urn:ogc:def:crs:EPSG::2043';

    /**
     * Abidjan 1987 / UTM zone 30N
     * Extent: Côte d'Ivoire (Ivory Coast) east of 6°W
     * Replaces Locodjo 65 / UTM 30N (EPSG code 2040).
     */
    public const EPSG_ABIDJAN_1987_UTM_ZONE_30N = 'urn:ogc:def:crs:EPSG::2041';

    /**
     * AbInvA96_2020 Grid
     * Extent: UK - on or related to the A96 highway from Aberdeen to Inverness
     * The CRS's definition through transformation ETRS89-GBR [OSNet v2009] to AbInvA96_2020-IRF (1) (code 9386) and
     * map projection AbInvA96_2020-TM (code 9385) emulates the AbInvA96_2020 Snake projection applied to ETRS89 as
     * realized through OSNet v2009.
     */
    public const EPSG_ABINVA96_2020_GRID = 'urn:ogc:def:crs:EPSG::9387';

    /**
     * Accra / Ghana National Grid
     * Extent: Ghana - onshore
     * Ellipsoid semi-major axis (a)=20926201 Gold Coast feet. ProjCRS sometimes found in metric form: 1 Gold Coast
     * foot = 0.3047997101815 m. Replaced by Leigon / Ghana Metric Grid from 1978.
     */
    public const EPSG_ACCRA_GHANA_NATIONAL_GRID = 'urn:ogc:def:crs:EPSG::2136';

    /**
     * Accra / TM 1 NW
     * Extent: Ghana - offshore.
     */
    public const EPSG_ACCRA_TM_1_NW = 'urn:ogc:def:crs:EPSG::2137';

    /**
     * Adindan / UTM zone 35N
     * Extent: South Sudan and Sudan - between 24°E and 30°E.
     */
    public const EPSG_ADINDAN_UTM_ZONE_35N = 'urn:ogc:def:crs:EPSG::20135';

    /**
     * Adindan / UTM zone 36N
     * Extent: Ethiopia - west of 36°E. South Sudan - east of 30°E. Sudan - between 30°E and 36°E.
     */
    public const EPSG_ADINDAN_UTM_ZONE_36N = 'urn:ogc:def:crs:EPSG::20136';

    /**
     * Adindan / UTM zone 37N
     * Extent: Eritrea. Ethiopia - between 36°E and 42°E. Sudan - east of 36°E.
     */
    public const EPSG_ADINDAN_UTM_ZONE_37N = 'urn:ogc:def:crs:EPSG::20137';

    /**
     * Adindan / UTM zone 38N
     * Extent: Ethiopia - east of 42°E.
     */
    public const EPSG_ADINDAN_UTM_ZONE_38N = 'urn:ogc:def:crs:EPSG::20138';

    /**
     * Afgooye / UTM zone 38N
     * Extent: Somalia - onshore north of equator and between 42°E and 48°E.
     */
    public const EPSG_AFGOOYE_UTM_ZONE_38N = 'urn:ogc:def:crs:EPSG::20538';

    /**
     * Afgooye / UTM zone 39N
     * Extent: Somalia - onshore east of 48°E.
     */
    public const EPSG_AFGOOYE_UTM_ZONE_39N = 'urn:ogc:def:crs:EPSG::20539';

    /**
     * AGD66 / ACT Standard Grid
     * Extent: Australia - Australian Capital Territory.
     */
    public const EPSG_AGD66_ACT_STANDARD_GRID = 'urn:ogc:def:crs:EPSG::5825';

    /**
     * AGD66 / AMG zone 49
     * Extent: Australia to 200 nautical mile EEZ boundary between 108°E and 114°E.
     */
    public const EPSG_AGD66_AMG_ZONE_49 = 'urn:ogc:def:crs:EPSG::20249';

    /**
     * AGD66 / AMG zone 50
     * Extent: Australia to 200 nautical mile EEZ boundary between 114°E and 120°E.
     */
    public const EPSG_AGD66_AMG_ZONE_50 = 'urn:ogc:def:crs:EPSG::20250';

    /**
     * AGD66 / AMG zone 51
     * Extent: Australia between 120°E and 126°E.
     */
    public const EPSG_AGD66_AMG_ZONE_51 = 'urn:ogc:def:crs:EPSG::20251';

    /**
     * AGD66 / AMG zone 52
     * Extent: Australia between 126°E and 132°E.
     */
    public const EPSG_AGD66_AMG_ZONE_52 = 'urn:ogc:def:crs:EPSG::20252';

    /**
     * AGD66 / AMG zone 53
     * Extent: Australia between 132°E and 138°E.
     */
    public const EPSG_AGD66_AMG_ZONE_53 = 'urn:ogc:def:crs:EPSG::20253';

    /**
     * AGD66 / AMG zone 54
     * Extent: Australia between 138°E and 144°E. Papua New Guinea - onshore west of 144°E.
     */
    public const EPSG_AGD66_AMG_ZONE_54 = 'urn:ogc:def:crs:EPSG::20254';

    /**
     * AGD66 / AMG zone 55
     * Extent: Australia between 144°E and 150°E. Papua New Guinea (PNG) - onshore between 144°E and 150°E.
     */
    public const EPSG_AGD66_AMG_ZONE_55 = 'urn:ogc:def:crs:EPSG::20255';

    /**
     * AGD66 / AMG zone 56
     * Extent: Australia between 150°E and 156°E. Papua New Guinea onshore east of 150°E.
     */
    public const EPSG_AGD66_AMG_ZONE_56 = 'urn:ogc:def:crs:EPSG::20256';

    /**
     * AGD66 / AMG zone 57
     * Extent: Australia including Lord Howe Island between 156°E and 162°E.
     */
    public const EPSG_AGD66_AMG_ZONE_57 = 'urn:ogc:def:crs:EPSG::20257';

    /**
     * AGD66 / AMG zone 58
     * Extent: Australia - offshore east of 162°E to 200 nautical mile EEZ boundary.
     */
    public const EPSG_AGD66_AMG_ZONE_58 = 'urn:ogc:def:crs:EPSG::20258';

    /**
     * AGD66 / Vicgrid66
     * Extent: Australia - Victoria
     * May also be used to display Victoria, New South Wales, Tasmania and South Australia as a single entity. Replaced
     * by Vicgrid94 (CRS code 3111) with effect from 2nd February 2000. Prior to 2000 this CRS was known as VICGRID.
     */
    public const EPSG_AGD66_VICGRID66 = 'urn:ogc:def:crs:EPSG::3110';

    /**
     * AGD84 / AMG zone 49
     * Extent: Australia to 200 nautical mile EEZ boundary between 108°E and 114°E.
     */
    public const EPSG_AGD84_AMG_ZONE_49 = 'urn:ogc:def:crs:EPSG::20349';

    /**
     * AGD84 / AMG zone 50
     * Extent: Australia to 200 nautical mile EEZ boundary between 114°E and 120°E.
     */
    public const EPSG_AGD84_AMG_ZONE_50 = 'urn:ogc:def:crs:EPSG::20350';

    /**
     * AGD84 / AMG zone 51
     * Extent: Australia between 120°E and 126°E.
     */
    public const EPSG_AGD84_AMG_ZONE_51 = 'urn:ogc:def:crs:EPSG::20351';

    /**
     * AGD84 / AMG zone 52
     * Extent: Australia - South Australia west of 132°E, Western Australia east of 126°E, offshore federal waters
     * between 126°E and 129°E.
     */
    public const EPSG_AGD84_AMG_ZONE_52 = 'urn:ogc:def:crs:EPSG::20352';

    /**
     * AGD84 / AMG zone 53
     * Extent: Australia - South Australia between 132°E and 138°E.
     */
    public const EPSG_AGD84_AMG_ZONE_53 = 'urn:ogc:def:crs:EPSG::20353';

    /**
     * AGD84 / AMG zone 54
     * Extent: Australia - South Australia east of 138°E, Queensland west of 144°E.
     */
    public const EPSG_AGD84_AMG_ZONE_54 = 'urn:ogc:def:crs:EPSG::20354';

    /**
     * AGD84 / AMG zone 55
     * Extent: Australia - Queensland between 144°E and 150°E.
     */
    public const EPSG_AGD84_AMG_ZONE_55 = 'urn:ogc:def:crs:EPSG::20355';

    /**
     * AGD84 / AMG zone 56
     * Extent: Australia - Queensland east of 150°E.
     */
    public const EPSG_AGD84_AMG_ZONE_56 = 'urn:ogc:def:crs:EPSG::20356';

    /**
     * Ain el Abd / Aramco Lambert
     * Extent: Saudi Arabia - onshore
     * Used by Saudi Aramco when area of interest crosses UTM zone boundary. Adopted by partners for Core Venture 1
     * (South Ghawar) area.
     */
    public const EPSG_AIN_EL_ABD_ARAMCO_LAMBERT = 'urn:ogc:def:crs:EPSG::2318';

    /**
     * Ain el Abd / Bahrain Grid
     * Extent: Bahrain - onshore.
     */
    public const EPSG_AIN_EL_ABD_BAHRAIN_GRID = 'urn:ogc:def:crs:EPSG::20499';

    /**
     * Ain el Abd / UTM zone 36N
     * Extent: Saudi Arabia - onshore west of 36°E
     * Replaced by MTRF-2000 / UTM zone 36N (CRS code 8836).
     */
    public const EPSG_AIN_EL_ABD_UTM_ZONE_36N = 'urn:ogc:def:crs:EPSG::20436';

    /**
     * Ain el Abd / UTM zone 37N
     * Extent: Saudi Arabia - onshore between 36°E and 42°E
     * Replaced by MTRF-2000 / UTM zone 37N (CRS code 8837).
     */
    public const EPSG_AIN_EL_ABD_UTM_ZONE_37N = 'urn:ogc:def:crs:EPSG::20437';

    /**
     * Ain el Abd / UTM zone 38N
     * Extent: Kuwait - west of 48°E. Saudi Arabia - between of 42°E and 48°E
     * Known in Kuwait as "KOC UTM". Used by KOC for engineering but not explorartion (see KOC Lambert, CRS code
     * 24600). In Saudi Arabia, replaced by MTRF-2000 / UTM zone 38N (CRS code 8838).
     */
    public const EPSG_AIN_EL_ABD_UTM_ZONE_38N = 'urn:ogc:def:crs:EPSG::20438';

    /**
     * Ain el Abd / UTM zone 39N
     * Extent: Kuwait - onshore east of 48°E. Saudi Arabia - onshore between 48°E and 54°E
     * Known in Kuwait as "KOC UTM". Used by KOC for engineering but not explorartion (see KOC Lambert, CRS code
     * 24600). In Saudi Arabia, replaced by MTRF-2000 / UTM zone 39N (CRS code 8839).
     */
    public const EPSG_AIN_EL_ABD_UTM_ZONE_39N = 'urn:ogc:def:crs:EPSG::20439';

    /**
     * Ain el Abd / UTM zone 40N
     * Extent: Saudi Arabia - east of 54°E
     * Replaced by MTRF-2000 / UTM zone 40N (CRS code 8840).
     */
    public const EPSG_AIN_EL_ABD_UTM_ZONE_40N = 'urn:ogc:def:crs:EPSG::20440';

    /**
     * Albanian 1987 / Gauss-Kruger zone 4
     * Extent: Albania - onshore.
     */
    public const EPSG_ALBANIAN_1987_GAUSS_KRUGER_ZONE_4 = 'urn:ogc:def:crs:EPSG::2462';

    /**
     * American Samoa 1962 / American Samoa Lambert
     * Extent: American Samoa - Tutuila, Aunu'u, Ofu, Olesega and Ta'u islands
     * Replaced by NAD83(HARN) / UTM zone 2S (projCRS 2195) as of mid-2000.
     */
    public const EPSG_AMERICAN_SAMOA_1962_AMERICAN_SAMOA_LAMBERT = 'urn:ogc:def:crs:EPSG::3102';

    /**
     * @deprecated use EPSG_RD instead
     */
    public const EPSG_AMERSFOORT_RD_NEW = 'urn:ogc:def:crs:EPSG::28992';

    /**
     * @deprecated use EPSG_RD_OLD instead
     */
    public const EPSG_AMERSFOORT_RD_OLD = 'urn:ogc:def:crs:EPSG::28991';

    /**
     * Ammassalik 1958 / Greenland zone 7 east
     * Extent: Greenland - Ammassalik area onshore
     * Historically also found with coordinate system axis abbreviations N/E (CS code 4501); second axis has
     * abbreviation E but is positive to the west.
     */
    public const EPSG_AMMASSALIK_1958_GREENLAND_ZONE_7_EAST = 'urn:ogc:def:crs:EPSG::2296';

    /**
     * Anguilla 1957 / British West Indies Grid
     * Extent: Anguilla - onshore.
     */
    public const EPSG_ANGUILLA_1957_BRITISH_WEST_INDIES_GRID = 'urn:ogc:def:crs:EPSG::2000';

    /**
     * Antigua 1943 / British West Indies Grid
     * Extent: Antigua island - onshore.
     */
    public const EPSG_ANTIGUA_1943_BRITISH_WEST_INDIES_GRID = 'urn:ogc:def:crs:EPSG::2001';

    /**
     * Aratu / UTM zone 22S
     * Extent: Brazil - offshore between 54°W and 48°W, including Pelotas basin.
     */
    public const EPSG_ARATU_UTM_ZONE_22S = 'urn:ogc:def:crs:EPSG::20822';

    /**
     * Aratu / UTM zone 23S
     * Extent: Brazil - offshore areas south of intersection of parallel of 2°55'S with coast and between 48°W and
     * 42°W including Santos basin.
     */
    public const EPSG_ARATU_UTM_ZONE_23S = 'urn:ogc:def:crs:EPSG::20823';

    /**
     * Aratu / UTM zone 24S
     * Extent: Brazil - between 42°W and 36°W, southern hemisphere offshore including Campos and Espirito Santo
     * basins; onshore Tucano basin area.
     */
    public const EPSG_ARATU_UTM_ZONE_24S = 'urn:ogc:def:crs:EPSG::20824';

    /**
     * Aratu / UTM zone 25S
     * Extent: Brazil - offshore between 36°W and 30°W, southern hemisphere.
     */
    public const EPSG_ARATU_UTM_ZONE_25S = 'urn:ogc:def:crs:EPSG::5337';

    /**
     * Arc 1950 / UTM zone 34S
     * Extent: Botswana and Zambia - west of 24°E.
     */
    public const EPSG_ARC_1950_UTM_ZONE_34S = 'urn:ogc:def:crs:EPSG::20934';

    /**
     * Arc 1950 / UTM zone 35S
     * Extent: Botswana - east of 24°E; Zambia - between 24°E and 30°E; Zimbabwe - west of 30°E.
     */
    public const EPSG_ARC_1950_UTM_ZONE_35S = 'urn:ogc:def:crs:EPSG::20935';

    /**
     * Arc 1950 / UTM zone 36S
     * Extent: Malawi. Zambia and Zimbabwe - east of 30°E.
     */
    public const EPSG_ARC_1950_UTM_ZONE_36S = 'urn:ogc:def:crs:EPSG::20936';

    /**
     * Arc 1960 / UTM zone 35N
     * Extent: Uganda - north of equator and west of 30°E.
     */
    public const EPSG_ARC_1960_UTM_ZONE_35N = 'urn:ogc:def:crs:EPSG::21095';

    /**
     * Arc 1960 / UTM zone 35S
     * Extent: Tanzania - west of 30°E; Uganda - south of equator and west of 30°E.
     */
    public const EPSG_ARC_1960_UTM_ZONE_35S = 'urn:ogc:def:crs:EPSG::21035';

    /**
     * Arc 1960 / UTM zone 36N
     * Extent: Kenya - north of equator and west of 36°E; Uganda - north of equator and east of 30°E.
     */
    public const EPSG_ARC_1960_UTM_ZONE_36N = 'urn:ogc:def:crs:EPSG::21096';

    /**
     * Arc 1960 / UTM zone 36S
     * Extent: Kenya - south of equator and west of 36°E; Tanzania - 30°E to 36°E; Uganda - south of equator and
     * east of 30°E.
     */
    public const EPSG_ARC_1960_UTM_ZONE_36S = 'urn:ogc:def:crs:EPSG::21036';

    /**
     * Arc 1960 / UTM zone 37N
     * Extent: Kenya - north of equator and east of 36°E.
     */
    public const EPSG_ARC_1960_UTM_ZONE_37N = 'urn:ogc:def:crs:EPSG::21097';

    /**
     * Arc 1960 / UTM zone 37S
     * Extent: Kenya - south of equator and east of 36°E; Tanzania - east of 36°E.
     */
    public const EPSG_ARC_1960_UTM_ZONE_37S = 'urn:ogc:def:crs:EPSG::21037';

    /**
     * Asse 2025 / 3-degree Gauss-Kruger zone 4 (E-N)
     * Extent: Germany - Lower Saxony - Asse mining area
     * Defined through 3-dimensional transformation from ETRS89/DREF91 Realization 2016 (see CT 10905). Coordinates are
     * close to but not identical to DHDN / 3-degree Gauss-Kruger zone 4 (E-N).
     */
    public const EPSG_ASSE_2025_3_DEGREE_GAUSS_KRUGER_ZONE_4_E_N = 'urn:ogc:def:crs:EPSG::10899';

    /**
     * Astro DOS 71 / SHLG71
     * Extent: St Helena, Ascension and Tristan da Cunha - St Helena Island - onshore
     * Replaced by SHMG2015 (CRS code 7887) from 2015.
     */
    public const EPSG_ASTRO_DOS_71_SHLG71 = 'urn:ogc:def:crs:EPSG::7877';

    /**
     * Astro DOS 71 / UTM zone 30S
     * Extent: St Helena, Ascension and Tristan da Cunha - St Helena Island - onshore
     * Replaced by SHMG2015 (CRS code 7887) from 2015.
     */
    public const EPSG_ASTRO_DOS_71_UTM_ZONE_30S = 'urn:ogc:def:crs:EPSG::7878';

    /**
     * ATF (Paris) / Nord de Guerre
     * Extent: France - Alsace.
     */
    public const EPSG_ATF_PARIS_NORD_DE_GUERRE = 'urn:ogc:def:crs:EPSG::27500';

    /**
     * ATS77 / MTM Nova Scotia zone 4
     * Extent: Canada - Nova Scotia - east of 63°W
     * In use from 1979. To be phased out in late 1990's.
     */
    public const EPSG_ATS77_MTM_NOVA_SCOTIA_ZONE_4 = 'urn:ogc:def:crs:EPSG::2294';

    /**
     * ATS77 / MTM Nova Scotia zone 5
     * Extent: Canada - Nova Scotia - west of 63°W
     * In use from 1979. To be phased out in late 1990's.
     */
    public const EPSG_ATS77_MTM_NOVA_SCOTIA_ZONE_5 = 'urn:ogc:def:crs:EPSG::2295';

    /**
     * ATS77 / New Brunswick Stereographic (ATS77)
     * Extent: Canada - New Brunswick
     * In use from 1979. Replaces NAD27 / NB Stereographic (CRS code 5588). Replaced by NAD83(CSRS) / NB Stereographic
     * (CRS code 2953).
     */
    public const EPSG_ATS77_NEW_BRUNSWICK_STEREOGRAPHIC_ATS77 = 'urn:ogc:def:crs:EPSG::2200';

    /**
     * ATS77 / Prince Edward Isl. Stereographic (ATS77)
     * Extent: Canada - Prince Edward Island
     * In use from 1979. To be phased out in late 1990's.
     */
    public const EPSG_ATS77_PRINCE_EDWARD_ISL_STEREOGRAPHIC_ATS77 = 'urn:ogc:def:crs:EPSG::2290';

    /**
     * ATS77 / UTM zone 19N
     * Extent: Canada - New Brunswick and Nova Scotia - west of 66°W
     * In use from 1979. To be phased out in late 1990's.
     */
    public const EPSG_ATS77_UTM_ZONE_19N = 'urn:ogc:def:crs:EPSG::2219';

    /**
     * ATS77 / UTM zone 20N
     * Extent: Canada - New Brunswick and Nova Scotia east of 66°W; Prince Edward Island
     * In use from 1979. To be phased out in late 1990's.
     */
    public const EPSG_ATS77_UTM_ZONE_20N = 'urn:ogc:def:crs:EPSG::2220';

    /**
     * Azores Central 1948 / UTM zone 26N
     * Extent: Portugal - central Azores onshore - Faial, Graciosa, Pico, Sao Jorge, Terceira.
     */
    public const EPSG_AZORES_CENTRAL_1948_UTM_ZONE_26N = 'urn:ogc:def:crs:EPSG::2189';

    /**
     * Azores Central 1995 / UTM zone 26N
     * Extent: Portugal - central Azores onshore - Faial, Graciosa, Pico, Sao Jorge, Terceira
     * Replaced by PTRA08 / UTM zone 26N (CRS code 5015).
     */
    public const EPSG_AZORES_CENTRAL_1995_UTM_ZONE_26N = 'urn:ogc:def:crs:EPSG::3063';

    /**
     * Azores Occidental 1939 / UTM zone 25N
     * Extent: Portugal - western Azores onshore - Flores, Corvo
     * Replaced by PTRA08 / UTM zone 25N (CRS code 5014).
     */
    public const EPSG_AZORES_OCCIDENTAL_1939_UTM_ZONE_25N = 'urn:ogc:def:crs:EPSG::2188';

    /**
     * Azores Oriental 1940 / UTM zone 26N
     * Extent: Portugal - eastern Azores onshore - Sao Miguel, Santa Maria, Formigas.
     */
    public const EPSG_AZORES_ORIENTAL_1940_UTM_ZONE_26N = 'urn:ogc:def:crs:EPSG::2190';

    /**
     * Azores Oriental 1995 / UTM zone 26N
     * Extent: Portugal - eastern Azores onshore - Sao Miguel, Santa Maria, Formigas
     * Replaced by PTRA08 / UTM zone 26N (CRS code 5015).
     */
    public const EPSG_AZORES_ORIENTAL_1995_UTM_ZONE_26N = 'urn:ogc:def:crs:EPSG::3062';

    /**
     * Barbados 1938 / Barbados National Grid
     * Extent: Barbados - onshore
     * Replaces Barbados 1938 / BWI Grid (code 21291) from 1983.
     */
    public const EPSG_BARBADOS_1938_BARBADOS_NATIONAL_GRID = 'urn:ogc:def:crs:EPSG::21292';

    /**
     * Barbados 1938 / British West Indies Grid
     * Extent: Barbados - onshore
     * Replaced by Barbados National Grid (code 21292) from 1983.
     */
    public const EPSG_BARBADOS_1938_BRITISH_WEST_INDIES_GRID = 'urn:ogc:def:crs:EPSG::21291';

    /**
     * Batavia (Jakarta) / NEIEZ
     * Extent: Indonesia - onshore - Bali, Java and western Sumatra
     * Replaced by Greenwich-based Batavia / NEIEZ (CRS code 3001).
     */
    public const EPSG_BATAVIA_JAKARTA_NEIEZ = 'urn:ogc:def:crs:EPSG::5330';

    /**
     * Batavia / NEIEZ
     * Extent: Indonesia - onshore - Bali, Java and western Sumatra.
     */
    public const EPSG_BATAVIA_NEIEZ = 'urn:ogc:def:crs:EPSG::3001';

    /**
     * Batavia / TM 109 SE
     * Extent: Indonesia - southern Java Sea offshore northwest Java
     * Used by Arco and BP for ONWJ.
     */
    public const EPSG_BATAVIA_TM_109_SE = 'urn:ogc:def:crs:EPSG::2308';

    /**
     * Batavia / UTM zone 48S
     * Extent: Indonesia - onshore Java and offshore southern Java Sea west of 108°E.
     */
    public const EPSG_BATAVIA_UTM_ZONE_48S = 'urn:ogc:def:crs:EPSG::21148';

    /**
     * Batavia / UTM zone 49S
     * Extent: Indonesia - onshore Java and Madura and offshore southern Java Sea and Madura Strait - between 108°E
     * and 114°E.
     */
    public const EPSG_BATAVIA_UTM_ZONE_49S = 'urn:ogc:def:crs:EPSG::21149';

    /**
     * Batavia / UTM zone 50S
     * Extent: Indonesia - onshore Java and Bali, offshore southern Java Sea, Madura Strait and western Bali Sea - east
     * of 114°E.
     */
    public const EPSG_BATAVIA_UTM_ZONE_50S = 'urn:ogc:def:crs:EPSG::21150';

    /**
     * BBT2000 / BBT-TM
     * Extent: Austria and Italy - on or related to the Brenner Base Tunnel rail route from Innsbruck to Fortezza
     * (Franzensfeste).
     */
    public const EPSG_BBT2000_BBT_TM = 'urn:ogc:def:crs:EPSG::10477';

    /**
     * BD50 (Brussels) / Belge Lambert 50
     * Extent: Belgium - onshore
     * Replaced by BD72 / Belge Lambert 72 (code 31300) and BD72 / Belgian Lambert 72 (code 31370).
     */
    public const EPSG_BD50_BRUSSELS_BELGE_LAMBERT_50 = 'urn:ogc:def:crs:EPSG::21500';

    /**
     * BD72 / Belge Lambert 72
     * Extent: Belgium - onshore
     * Replaces 21500 (BD50 / Belge Lambert 50). An alternative - BD72 / Belgian Lambert 72 (code 31370) - was
     * introduced in 2000 to use the standard Lambert Conic Conformal (2SP) projection method (code 9802). EPSG
     * recommends this alternative.
     */
    public const EPSG_BD72_BELGE_LAMBERT_72 = 'urn:ogc:def:crs:EPSG::31300';

    /**
     * BD72 / Belgian Lambert 72
     * Extent: Belgium - onshore
     * Introduced in 2000 as an alternative to CRS code 31300 to avoid the special projection method LCC (2SP Belgium)
     * (code 9803). If software cannot handle latitude of origin 90°N, use latitude of origin = 50°47'57.704"N with
     * Nf = 165372.956 m.
     */
    public const EPSG_BD72_BELGIAN_LAMBERT_72 = 'urn:ogc:def:crs:EPSG::31370';

    /**
     * BDA2000 / Bermuda 2000 National Grid
     * Extent: Bermuda
     * Replaces Bermuda 1957 / UTM zone 20N (alias Bermuda National Grid) CRS code 3769).
     */
    public const EPSG_BDA2000_BERMUDA_2000_NATIONAL_GRID = 'urn:ogc:def:crs:EPSG::3770';

    /**
     * Beduaram / TM 13 NE
     * Extent: Niger - southeast
     * Used by Elf in 1986.
     */
    public const EPSG_BEDUARAM_TM_13_NE = 'urn:ogc:def:crs:EPSG::2931';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 102E
     * Extent: China - between 100°30'E and 103°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 45 (code 2421). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 102E (code 2379).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_102E = 'urn:ogc:def:crs:EPSG::2431';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 105E
     * Extent: China - between 103°30'E and 106°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 35 (code 2411). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 105E (code 2380).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_105E = 'urn:ogc:def:crs:EPSG::2432';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 108E
     * Extent: China - onshore between 106°30'E and 109°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 36 (code 2412). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 108E (code 2381).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_108E = 'urn:ogc:def:crs:EPSG::2433';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 111E
     * Extent: China - onshore between 109°30'E and 112°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 37 (code 2413). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 111E (code 2382).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_111E = 'urn:ogc:def:crs:EPSG::2434';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 114E
     * Extent: China - onshore between 112°30'E and 115°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 38 (code 2414). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 114E (code 2383).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_114E = 'urn:ogc:def:crs:EPSG::2435';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 117E
     * Extent: China - onshore between 115°30'E and 118°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 39 (code 2415). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 117E (code 2384).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_117E = 'urn:ogc:def:crs:EPSG::2436';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 120E
     * Extent: China - onshore between 118°30'E and 121°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 40 (code 2416). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 120E (code 2385).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_120E = 'urn:ogc:def:crs:EPSG::2437';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 123E
     * Extent: China - onshore between 121°30'E and 124°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 41 (code 2417). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 123E (code 2386).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_123E = 'urn:ogc:def:crs:EPSG::2438';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 126E
     * Extent: China - onshore between 124°30'E and 127°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 42 (code 2418). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 126E (code 2387).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_126E = 'urn:ogc:def:crs:EPSG::2439';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 129E
     * Extent: China - between 127°30'E and 130°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 43 (code 2419). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 129E (code 2388).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_129E = 'urn:ogc:def:crs:EPSG::2440';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 132E
     * Extent: China - between 130°30'E and 133°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 44 (code 2420). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 132E (code 2389).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_132E = 'urn:ogc:def:crs:EPSG::2441';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 135E
     * Extent: China - east of 133°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 45 (code 2421). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 135E (code 2390).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_135E = 'urn:ogc:def:crs:EPSG::2442';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 75E
     * Extent: China - west of 76°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 25 (code 2401). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 75E (code 2370).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_75E = 'urn:ogc:def:crs:EPSG::2422';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 78E
     * Extent: China - between 76°30'E and 79°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 26 (code 2402). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 78E (code 2371).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_78E = 'urn:ogc:def:crs:EPSG::2423';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 81E
     * Extent: China - between 79°30'E and 82°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 27 (code 2403). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 81E (code 2372).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_81E = 'urn:ogc:def:crs:EPSG::2424';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 84E
     * Extent: China - between 82°30'E and 85°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 28 (code 2404). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 84E (code 2373).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_84E = 'urn:ogc:def:crs:EPSG::2425';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 87E
     * Extent: China - between 85°30'E and 88°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 29 (code 2405). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 87E (code 2374).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_87E = 'urn:ogc:def:crs:EPSG::2426';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 90E
     * Extent: China - between 88°30'E and 91°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 30 (code 2406). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 90E (code 2375).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_90E = 'urn:ogc:def:crs:EPSG::2427';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 93E
     * Extent: China - between 91°30'E and 94°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 31 (code 2407). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 93E (code 2376).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_93E = 'urn:ogc:def:crs:EPSG::2428';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 96E
     * Extent: China - between 94°30'E and 97°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 32 (code 2408). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 96E (code 2377).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_96E = 'urn:ogc:def:crs:EPSG::2429';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger CM 99E
     * Extent: China - between 97°30'E and 100°30'E
     * Truncated form of Beijing 1954 / 3-degree Gauss-Kruger zone 33 (code 2409). Replaced by Xian 1980 / 3-degree
     * Gauss-Kruger CM 99E (code 2378).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_CM_99E = 'urn:ogc:def:crs:EPSG::2430';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 25
     * Extent: China - west of 76°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 75E (code 2422). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 25 (code 2349).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_25 = 'urn:ogc:def:crs:EPSG::2401';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 26
     * Extent: China - between 76°30'E and 79°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 78E (code 2423). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 26 (code 2350).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_26 = 'urn:ogc:def:crs:EPSG::2402';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 27
     * Extent: China - between 79°30'E and 82°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 81E (code 2424). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 27 (code 2351).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_27 = 'urn:ogc:def:crs:EPSG::2403';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 28
     * Extent: China - between 82°30'E and 85°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 84E (code 2425). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 28 (code 2352).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_28 = 'urn:ogc:def:crs:EPSG::2404';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 29
     * Extent: China - between 85°30'E and 88°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 87E (code 2426). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 29 (code 2353).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_29 = 'urn:ogc:def:crs:EPSG::2405';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 30
     * Extent: China - between 88°30'E and 91°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 90E (code 2427). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 30 (code 2354).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_30 = 'urn:ogc:def:crs:EPSG::2406';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 31
     * Extent: China - between 91°30'E and 94°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 93E (code 2428). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 31 (code 2355).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_31 = 'urn:ogc:def:crs:EPSG::2407';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 32
     * Extent: China - between 94°30'E and 97°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 96E (code 2429). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 32 (code 2356).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_32 = 'urn:ogc:def:crs:EPSG::2408';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 33
     * Extent: China - between 97°30'E and 100°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 99E (code 2430). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 33 (code 2357).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_33 = 'urn:ogc:def:crs:EPSG::2409';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 34
     * Extent: China - between 100°30'E and 103°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 102E (code 2431). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 34 (code 2358).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_34 = 'urn:ogc:def:crs:EPSG::2410';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 35
     * Extent: China - between 103°30'E and 106°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 105E (code 2432). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 35 (code 2359).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_35 = 'urn:ogc:def:crs:EPSG::2411';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 36
     * Extent: China - onshore between 106°30'E and 109°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 108E (code 2433). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 36 (code 2360).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_36 = 'urn:ogc:def:crs:EPSG::2412';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 37
     * Extent: China - onshore between 109°30'E and 112°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 111E (code 2434). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 37 (code 2361).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_37 = 'urn:ogc:def:crs:EPSG::2413';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 38
     * Extent: China - onshore between 112°30'E and 115°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 114E (code 2435). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 38 (code 2362).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_38 = 'urn:ogc:def:crs:EPSG::2414';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 39
     * Extent: China - onshore between 115°30'E and 118°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 117E (code 2436). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 39 (code 2363).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_39 = 'urn:ogc:def:crs:EPSG::2415';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 40
     * Extent: China - onshore between 118°30'E and 121°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 120E (code 2437). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 40 (code 2364).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_40 = 'urn:ogc:def:crs:EPSG::2416';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 41
     * Extent: China - onshore between 121°30'E and 124°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 123E (code 2438). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 41 (code 2365).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_41 = 'urn:ogc:def:crs:EPSG::2417';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 42
     * Extent: China - onshore between 124°30'E and 127°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 126E (code 2439). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 42 (code 2366).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_42 = 'urn:ogc:def:crs:EPSG::2418';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 43
     * Extent: China - between 127°30'E and 130°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 129E (code 2440). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 43 (code 2367).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_43 = 'urn:ogc:def:crs:EPSG::2419';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 44
     * Extent: China - between 130°30'E and 133°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 132E (code 2441). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 44 (code 2368).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_44 = 'urn:ogc:def:crs:EPSG::2420';

    /**
     * Beijing 1954 / 3-degree Gauss-Kruger zone 45
     * Extent: China - east of 133°30'E
     * Also found with truncated false easting - see Beijing 1954 / 3-degree Gauss-Kruger CM 135E (code 2442). Replaced
     * by Xian 1980 / 3-degree Gauss-Kruger zone 45 (code 2369).
     */
    public const EPSG_BEIJING_1954_3_DEGREE_GAUSS_KRUGER_ZONE_45 = 'urn:ogc:def:crs:EPSG::2421';

    /**
     * Beijing 1954 / Gauss-Kruger CM 105E
     * Extent: China - onshore between 102°E and 108°E
     * Truncated form of Beijing 1954 / Gauss-Kruger zone 18 (code 21418). Replaced by Xian 1980 / Gauss-Kruger CM 105E
     * (code 2343).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_CM_105E = 'urn:ogc:def:crs:EPSG::21458';

    /**
     * Beijing 1954 / Gauss-Kruger CM 111E
     * Extent: China - onshore between 108°E and 114°E
     * Truncated form of Beijing 1954 / Gauss-Kruger zone 19 (code 21419). Replaced by Xian 1980 / Gauss-Kruger CM 111E
     * (code 2344).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_CM_111E = 'urn:ogc:def:crs:EPSG::21459';

    /**
     * Beijing 1954 / Gauss-Kruger CM 117E
     * Extent: China - onshore between 114°E and 120°E
     * Truncated form of Beijing 1954 / Gauss-Kruger zone 20 (code 21420). Replaced by Xian 1980 / Gauss-Kruger CM 117E
     * (code 2345).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_CM_117E = 'urn:ogc:def:crs:EPSG::21460';

    /**
     * Beijing 1954 / Gauss-Kruger CM 123E
     * Extent: China - onshore between 120°E and 126°E
     * Truncated form of Beijing 1954 / Gauss-Kruger zone 21 (code 21421). Replaced by Xian 1980 / Gauss-Kruger CM 123E
     * (code 2346).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_CM_123E = 'urn:ogc:def:crs:EPSG::21461';

    /**
     * Beijing 1954 / Gauss-Kruger CM 129E
     * Extent: China - onshore between 126°E and 132°E
     * Truncated form of Beijing 1954 / Gauss-Kruger zone 22 (code 21422). Replaced by Xian 1980 / Gauss-Kruger CM 129E
     * (code 2347).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_CM_129E = 'urn:ogc:def:crs:EPSG::21462';

    /**
     * Beijing 1954 / Gauss-Kruger CM 135E
     * Extent: China - east of 132°E
     * Truncated form of Beijing 1954 / Gauss-Kruger zone 33 (code 21423). Replaced by Xian 1980 / Gauss-Kruger CM 135E
     * (code 2348).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_CM_135E = 'urn:ogc:def:crs:EPSG::21463';

    /**
     * Beijing 1954 / Gauss-Kruger CM 75E
     * Extent: China - west of 78°E
     * Truncated form of Beijing 1954 / Gauss-Kruger zone 13 (code 21413). Replaced by Xian 1980 / Gauss-Kruger CM 75E
     * (code 2338).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_CM_75E = 'urn:ogc:def:crs:EPSG::21453';

    /**
     * Beijing 1954 / Gauss-Kruger CM 81E
     * Extent: China - between 78°E and 84°E
     * Truncated form of Beijing 1954 / Gauss-Kruger zone 14 (code 21414). Replaced by Xian 1980 / Gauss-Kruger CM 81E
     * (code 2339).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_CM_81E = 'urn:ogc:def:crs:EPSG::21454';

    /**
     * Beijing 1954 / Gauss-Kruger CM 87E
     * Extent: China - between 84°E and 90°E
     * Truncated form of Beijing 1954 / Gauss-Kruger zone 15 (code 21415). Replaced by Xian 1980 / Gauss-Kruger CM 87E
     * (code 2340).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_CM_87E = 'urn:ogc:def:crs:EPSG::21455';

    /**
     * Beijing 1954 / Gauss-Kruger CM 93E
     * Extent: China - between 90°E and 96°E
     * Truncated form of Beijing 1954 / Gauss-Kruger zone 16 (code 21416). Replaced by Xian 1980 / Gauss-Kruger CM 93E
     * (code 2341).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_CM_93E = 'urn:ogc:def:crs:EPSG::21456';

    /**
     * Beijing 1954 / Gauss-Kruger CM 99E
     * Extent: China - between 96°E and 102°E
     * Truncated form of Beijing 1954 / Gauss-Kruger zone 17 (code 21417). Replaced by Xian 1980 / Gauss-Kruger CM 99E
     * (code 2342).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_CM_99E = 'urn:ogc:def:crs:EPSG::21457';

    /**
     * Beijing 1954 / Gauss-Kruger zone 13
     * Extent: China - west of 78°E
     * Also found with truncated false easting - see Beijing 1954 / Gauss-Kruger CM 75E (code 24153). Replaced by Xian
     * 1980 / Gauss-Kruger zone 13 (code 2327).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_ZONE_13 = 'urn:ogc:def:crs:EPSG::21413';

    /**
     * Beijing 1954 / Gauss-Kruger zone 14
     * Extent: China - between 78°E and 84°E
     * Also found with truncated false easting - see Beijing 1954 / Gauss-Kruger CM 81E (code 24154). Replaced by Xian
     * 1980 / Gauss-Kruger zone 14 (code 2328).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_ZONE_14 = 'urn:ogc:def:crs:EPSG::21414';

    /**
     * Beijing 1954 / Gauss-Kruger zone 15
     * Extent: China - between 84°E and 90°E
     * Also found with truncated false easting - see Beijing 1954 / Gauss-Kruger CM 87E (code 24155). Replaced by Xian
     * 1980 / Gauss-Kruger zone 15 (code 2329).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_ZONE_15 = 'urn:ogc:def:crs:EPSG::21415';

    /**
     * Beijing 1954 / Gauss-Kruger zone 16
     * Extent: China - between 90°E and 96°E
     * Also found with truncated false easting - see Beijing 1954 / Gauss-Kruger CM 93E (code 24156). Replaced by Xian
     * 1980 / Gauss-Kruger zone 16 (code 2330).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_ZONE_16 = 'urn:ogc:def:crs:EPSG::21416';

    /**
     * Beijing 1954 / Gauss-Kruger zone 17
     * Extent: China - between 96°E and 102°E
     * Also found with truncated false easting - see Beijing 1954 / Gauss-Kruger CM 99E (code 24157). Replaced by Xian
     * 1980 / Gauss-Kruger zone 17 (code 2331).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_ZONE_17 = 'urn:ogc:def:crs:EPSG::21417';

    /**
     * Beijing 1954 / Gauss-Kruger zone 18
     * Extent: China - onshore between 102°E and 108°E
     * Also found with truncated false easting - see Beijing 1954 / Gauss-Kruger CM 105E (code 24158). Replaced by Xian
     * 1980 / Gauss-Kruger zone 18 (code 2332).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_ZONE_18 = 'urn:ogc:def:crs:EPSG::21418';

    /**
     * Beijing 1954 / Gauss-Kruger zone 19
     * Extent: China - onshore between 108°E and 114°E
     * Also found with truncated false easting - see Beijing 1954 / Gauss-Kruger CM 111E (code 24159). Replaced by Xian
     * 1980 / Gauss-Kruger zone 19 (code 2333).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_ZONE_19 = 'urn:ogc:def:crs:EPSG::21419';

    /**
     * Beijing 1954 / Gauss-Kruger zone 20
     * Extent: China - onshore between 114°E and 120°E
     * Also found with truncated false easting - see Beijing 1954 / Gauss-Kruger CM 117E (code 24160). Replaced by Xian
     * 1980 / Gauss-Kruger zone 20 (code 2334).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_ZONE_20 = 'urn:ogc:def:crs:EPSG::21420';

    /**
     * Beijing 1954 / Gauss-Kruger zone 21
     * Extent: China - onshore between 120°E and 126°E
     * Also found with truncated false easting - see Beijing 1954 / Gauss-Kruger CM 123E (code 24161). Replaced by Xian
     * 1980 / Gauss-Kruger zone 21 (code 2335).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_ZONE_21 = 'urn:ogc:def:crs:EPSG::21421';

    /**
     * Beijing 1954 / Gauss-Kruger zone 22
     * Extent: China - onshore between 126°E and 132°E
     * Also found with truncated false easting - see Beijing 1954 / Gauss-Kruger CM 129E (code 24162). Replaced by Xian
     * 1980 / Gauss-Kruger zone 22 (code 2336).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_ZONE_22 = 'urn:ogc:def:crs:EPSG::21422';

    /**
     * Beijing 1954 / Gauss-Kruger zone 23
     * Extent: China - east of 132°E
     * Also found with truncated false easting - see Beijing 1954 / Gauss-Kruger CM 135E (code 24163). Replaced by Xian
     * 1980 / Gauss-Kruger zone 23 (code 2337).
     */
    public const EPSG_BEIJING_1954_GAUSS_KRUGER_ZONE_23 = 'urn:ogc:def:crs:EPSG::21423';

    /**
     * Bermuda 1957 / UTM zone 20N
     * Extent: Bermuda - onshore
     * Replaced by BDA2000 / Bermuda 2000 National Grid (alias BNG2000) (CRS code 3770).
     */
    public const EPSG_BERMUDA_1957_UTM_ZONE_20N = 'urn:ogc:def:crs:EPSG::3769';

    /**
     * @deprecated use EPSG_CH1903_BERN_LV03C instead
     */
    public const EPSG_BERN_1898_BERN_LV03C = 'urn:ogc:def:crs:EPSG::21780';

    /**
     * @deprecated use EPSG_ETRS89_BGR_BGS2005_CCS2005 instead
     */
    public const EPSG_BGS2005_CCS2005 = 'urn:ogc:def:crs:EPSG::7801';

    /**
     * @deprecated use EPSG_ETRS89_BGR_BGS2005_UTM_ZONE_34N instead
     */
    public const EPSG_BGS2005_UTM_ZONE_34N = 'urn:ogc:def:crs:EPSG::7803';

    /**
     * @deprecated use EPSG_ETRS89_BGR_BGS2005_UTM_ZONE_34N_N_E instead
     */
    public const EPSG_BGS2005_UTM_ZONE_34N_N_E = 'urn:ogc:def:crs:EPSG::7799';

    /**
     * @deprecated use EPSG_ETRS89_BGR_BGS2005_UTM_ZONE_35N instead
     */
    public const EPSG_BGS2005_UTM_ZONE_35N = 'urn:ogc:def:crs:EPSG::9391';

    /**
     * @deprecated use EPSG_ETRS89_BGR_BGS2005_UTM_ZONE_35N_N_E instead
     */
    public const EPSG_BGS2005_UTM_ZONE_35N_N_E = 'urn:ogc:def:crs:EPSG::7800';

    /**
     * @deprecated use EPSG_ETRS89_BGR_BGS2005_UTM_ZONE_36N instead
     */
    public const EPSG_BGS2005_UTM_ZONE_36N = 'urn:ogc:def:crs:EPSG::7805';

    /**
     * @deprecated use EPSG_ETRS89_BIH_BH_ETRS89_TM instead
     */
    public const EPSG_BH_ETRS89_TM = 'urn:ogc:def:crs:EPSG::10329';

    /**
     * Bissau / UTM zone 28N
     * Extent: Guinea-Bissau - onshore.
     */
    public const EPSG_BISSAU_UTM_ZONE_28N = 'urn:ogc:def:crs:EPSG::2095';

    /**
     * Bogota 1975 / Colombia Bogota zone
     * Extent: Colombia - onshore between 1°30'W and 1°30'E of Bogota (approximately 75°35'W and 72°35'W of
     * Greenwich)
     * Replaced by MAGNA-SIRGAS / Colombia Bogota zone (CRS code 3116).
     */
    public const EPSG_BOGOTA_1975_COLOMBIA_BOGOTA_ZONE = 'urn:ogc:def:crs:EPSG::21897';

    /**
     * Bogota 1975 / Colombia East Central zone
     * Extent: Colombia - onshore between 1°30'E and 4°30'E of Bogota (approximately 72°35'W and 69°35'W of
     * Greenwich)
     * Replaced by MAGNA-SIRGAS / Colombia East Central zone (CRS code 3117).
     */
    public const EPSG_BOGOTA_1975_COLOMBIA_EAST_CENTRAL_ZONE = 'urn:ogc:def:crs:EPSG::21898';

    /**
     * Bogota 1975 / Colombia East zone
     * Extent: Colombia - east of 4°30'E of Bogota (approximately 69°35'W of Greenwich)
     * Replaced by MAGNA-SIRGAS / Colombia East zone (CRS code 3118).
     */
    public const EPSG_BOGOTA_1975_COLOMBIA_EAST_ZONE = 'urn:ogc:def:crs:EPSG::21899';

    /**
     * Bogota 1975 / Colombia West zone
     * Extent: Colombia - mainland onshore west of 1°30'W of Bogota (approximately 75°35'W of Greenwich)
     * Replaced by MAGNA-SIRGAS / Colombia Far West zone and MAGNA-SIRGAS / Colombia West zone (CRS codes 3114 and
     * 3115).
     */
    public const EPSG_BOGOTA_1975_COLOMBIA_WEST_ZONE = 'urn:ogc:def:crs:EPSG::21896';

    /**
     * Bogota 1975 / UTM zone 18N
     * Extent: Colombia - offshore Caribbean west of 72°W of Greenwich.
     */
    public const EPSG_BOGOTA_1975_UTM_ZONE_18N = 'urn:ogc:def:crs:EPSG::21818';

    /**
     * Bonaire DPnet
     * Extent: Bonaire, Sint Eustatius and Saba (BES Islands or Caribbean Netherlands) - Bonaire - onshore.
     */
    public const EPSG_BONAIRE_DPNET = 'urn:ogc:def:crs:EPSG::10759';

    /**
     * Cadastre 1997 / UTM zone 38S
     * Extent: Mayotte - onshore
     * Replaces Combani 1950 / UTM zone 38S (CRS code 2980) for cadastral purposes only. For other purposes see RGM04 /
     * UTM zone 38S (CRS code 4471).
     */
    public const EPSG_CADASTRE_1997_UTM_ZONE_38S = 'urn:ogc:def:crs:EPSG::5879';

    /**
     * Camacupa 1948 / TM 11.30 SE
     * Extent: Angola - offshore block 15
     * Used by Esso Angola for offshore blocks 15 and 24.
     */
    public const EPSG_CAMACUPA_1948_TM_11_30_SE = 'urn:ogc:def:crs:EPSG::22091';

    /**
     * Camacupa 1948 / TM 12 SE
     * Extent: Angola - Angola proper - offshore
     * Used for exploration and production geoscience activity. Note: WGS 84 / TM 12 SE (CRS code 5842) used for Angola
     * LNG project.
     */
    public const EPSG_CAMACUPA_1948_TM_12_SE = 'urn:ogc:def:crs:EPSG::22092';

    /**
     * Camacupa 1948 / UTM zone 32S
     * Extent: Angola - Angola proper - offshore - west of 12°E.
     */
    public const EPSG_CAMACUPA_1948_UTM_ZONE_32S = 'urn:ogc:def:crs:EPSG::22032';

    /**
     * Camacupa 1948 / UTM zone 33S
     * Extent: Angola - Angola proper between 12°E and 18°E.
     */
    public const EPSG_CAMACUPA_1948_UTM_ZONE_33S = 'urn:ogc:def:crs:EPSG::22033';

    /**
     * Campo Inchauspe / Argentina 1
     * Extent: Argentina - west of 70°30'W.
     */
    public const EPSG_CAMPO_INCHAUSPE_ARGENTINA_1 = 'urn:ogc:def:crs:EPSG::22191';

    /**
     * Campo Inchauspe / Argentina 2
     * Extent: Argentina - between 70°30'W and 67°30'W, onshore mainland.
     */
    public const EPSG_CAMPO_INCHAUSPE_ARGENTINA_2 = 'urn:ogc:def:crs:EPSG::22192';

    /**
     * Campo Inchauspe / Argentina 3
     * Extent: Argentina - between 67°30'W and 64°30'W, onshore mainland.
     */
    public const EPSG_CAMPO_INCHAUSPE_ARGENTINA_3 = 'urn:ogc:def:crs:EPSG::22193';

    /**
     * Campo Inchauspe / Argentina 4
     * Extent: Argentina - between 64°30'W and 61°30'W, onshore mainland.
     */
    public const EPSG_CAMPO_INCHAUSPE_ARGENTINA_4 = 'urn:ogc:def:crs:EPSG::22194';

    /**
     * Campo Inchauspe / Argentina 5
     * Extent: Argentina - between 61°30'W and 58°30'W onshore.
     */
    public const EPSG_CAMPO_INCHAUSPE_ARGENTINA_5 = 'urn:ogc:def:crs:EPSG::22195';

    /**
     * Campo Inchauspe / Argentina 6
     * Extent: Argentina - between 58°30'W and 55°30'W, onshore.
     */
    public const EPSG_CAMPO_INCHAUSPE_ARGENTINA_6 = 'urn:ogc:def:crs:EPSG::22196';

    /**
     * Campo Inchauspe / Argentina 7
     * Extent: Argentina - east of 55°30'W, onshore.
     */
    public const EPSG_CAMPO_INCHAUSPE_ARGENTINA_7 = 'urn:ogc:def:crs:EPSG::22197';

    /**
     * Campo Inchauspe / UTM zone 19S
     * Extent: Argentina - Tierra del Fuego offshore Atlantic west of 66°W.
     */
    public const EPSG_CAMPO_INCHAUSPE_UTM_ZONE_19S = 'urn:ogc:def:crs:EPSG::2315';

    /**
     * Campo Inchauspe / UTM zone 20S
     * Extent: Argentina - Tierra del Fuego offshore Atlantic east of 66°W.
     */
    public const EPSG_CAMPO_INCHAUSPE_UTM_ZONE_20S = 'urn:ogc:def:crs:EPSG::2316';

    /**
     * Cape / Lo15
     * Extent: Namibia - Walvis Bay.
     */
    public const EPSG_CAPE_LO15 = 'urn:ogc:def:crs:EPSG::22275';

    /**
     * Cape / Lo17
     * Extent: South Africa - onshore west of 18°E.
     */
    public const EPSG_CAPE_LO17 = 'urn:ogc:def:crs:EPSG::22277';

    /**
     * Cape / Lo19
     * Extent: South Africa - onshore between 18°E and 20°E.
     */
    public const EPSG_CAPE_LO19 = 'urn:ogc:def:crs:EPSG::22279';

    /**
     * Cape / Lo21
     * Extent: South Africa - onshore between 20°E and 22°E.
     */
    public const EPSG_CAPE_LO21 = 'urn:ogc:def:crs:EPSG::22281';

    /**
     * Cape / Lo23
     * Extent: South Africa - onshore between 22°E and 24°E.
     */
    public const EPSG_CAPE_LO23 = 'urn:ogc:def:crs:EPSG::22283';

    /**
     * Cape / Lo25
     * Extent: South Africa - onshore between 24°E and 26°E.
     */
    public const EPSG_CAPE_LO25 = 'urn:ogc:def:crs:EPSG::22285';

    /**
     * Cape / Lo27
     * Extent: Lesotho - west of 28°E. South Africa - onshore between 26°E and 28°E.
     */
    public const EPSG_CAPE_LO27 = 'urn:ogc:def:crs:EPSG::22287';

    /**
     * Cape / Lo29
     * Extent: Lesotho - east of 28°E. South Africa - onshore between 28°E and 30°E.
     */
    public const EPSG_CAPE_LO29 = 'urn:ogc:def:crs:EPSG::22289';

    /**
     * Cape / Lo31
     * Extent: South Africa - onshore between 30°E and 32°E. Eswatini (Swaziland).
     */
    public const EPSG_CAPE_LO31 = 'urn:ogc:def:crs:EPSG::22291';

    /**
     * Cape / Lo33
     * Extent: South Africa - east of 32°E.
     */
    public const EPSG_CAPE_LO33 = 'urn:ogc:def:crs:EPSG::22293';

    /**
     * Cape / UTM zone 34S
     * Extent: Botswana - west of 24°E.
     */
    public const EPSG_CAPE_UTM_ZONE_34S = 'urn:ogc:def:crs:EPSG::22234';

    /**
     * Cape / UTM zone 35S
     * Extent: Botswana - east of 24°E.
     */
    public const EPSG_CAPE_UTM_ZONE_35S = 'urn:ogc:def:crs:EPSG::22235';

    /**
     * Carthage / Nord Tunisie
     * Extent: Tunisia - onshore north of 38.5 grads North (34°39'N).
     */
    public const EPSG_CARTHAGE_NORD_TUNISIE = 'urn:ogc:def:crs:EPSG::22391';

    /**
     * Carthage / Sud Tunisie
     * Extent: Tunisia - onshore south of 38.5 grads North (34°39'N).
     */
    public const EPSG_CARTHAGE_SUD_TUNISIE = 'urn:ogc:def:crs:EPSG::22392';

    /**
     * Carthage / TM 11 NE
     * Extent: Tunisia - offshore.
     */
    public const EPSG_CARTHAGE_TM_11_NE = 'urn:ogc:def:crs:EPSG::2088';

    /**
     * Carthage / UTM zone 32N
     * Extent: Tunisia - offshore.
     */
    public const EPSG_CARTHAGE_UTM_ZONE_32N = 'urn:ogc:def:crs:EPSG::22332';

    /**
     * CATRF2022e2020 / Puerto Rico and US Virgin Islands
     * Extent: Puerto Rico and US Virgin Islands - onshore
     * See code 24310 for equivalent CRS in (international) feet.
     */
    public const EPSG_CATRF2022E2020_PUERTO_RICO_AND_US_VIRGIN_ISLANDS = 'urn:ogc:def:crs:EPSG::24309';

    /**
     * CATRF2022e2020 / Puerto Rico and US Virgin Islands (ft)
     * Extent: Puerto Rico and US Virgin Islands - onshore
     * See code 24309 for equivalent CRS in meters.
     */
    public const EPSG_CATRF2022E2020_PUERTO_RICO_AND_US_VIRGIN_ISLANDS_FT = 'urn:ogc:def:crs:EPSG::24310';

    /**
     * Cayman Islands National Grid 2011
     * Extent: Cayman Islands. Includes Grand Cayman, Little Cayman and Cayman Brac.
     */
    public const EPSG_CAYMAN_ISLANDS_NATIONAL_GRID_2011 = 'urn:ogc:def:crs:EPSG::6391';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 102E
     * Extent: China - between 100°30'E and 103°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 34 (code 4522).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_102E = 'urn:ogc:def:crs:EPSG::4543';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 105E
     * Extent: China - between 103°30'E and 106°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 35 (code 4523).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_105E = 'urn:ogc:def:crs:EPSG::4544';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 108E
     * Extent: China - onshore between 106°30'E and 109°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 36 (code 4524).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_108E = 'urn:ogc:def:crs:EPSG::4545';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 111E
     * Extent: China - onshore between 109°30'E and 112°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 37 (code 4525).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_111E = 'urn:ogc:def:crs:EPSG::4546';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 114E
     * Extent: China - onshore between 112°30'E and 115°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 38 (code 4526).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_114E = 'urn:ogc:def:crs:EPSG::4547';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 117E
     * Extent: China - onshore between 115°30'E and 118°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 39 (code 4527).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_117E = 'urn:ogc:def:crs:EPSG::4548';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 120E
     * Extent: China - onshore between 118°30'E and 121°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 40 (code 4528).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_120E = 'urn:ogc:def:crs:EPSG::4549';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 123E
     * Extent: China - onshore between 121°30'E and 124°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 41 (code 4529).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_123E = 'urn:ogc:def:crs:EPSG::4550';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 126E
     * Extent: China - onshore between 124°30'E and 127°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 42 (code 4530).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_126E = 'urn:ogc:def:crs:EPSG::4551';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 129E
     * Extent: China - between 127°30'E and 130°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 43 (code 4531).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_129E = 'urn:ogc:def:crs:EPSG::4552';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 132E
     * Extent: China - between 130°30'E and 133°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 44 (code 4532).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_132E = 'urn:ogc:def:crs:EPSG::4553';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 135E
     * Extent: China - east of 133°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 45 (code 4533).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_135E = 'urn:ogc:def:crs:EPSG::4554';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 75E
     * Extent: China - west of 76°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 25 (code 4513).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_75E = 'urn:ogc:def:crs:EPSG::4534';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 78E
     * Extent: China - between 76°30'E and 79°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 26 (code 4514).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_78E = 'urn:ogc:def:crs:EPSG::4535';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 81E
     * Extent: China - between 79°30'E and 82°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 27 (code 4515).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_81E = 'urn:ogc:def:crs:EPSG::4536';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 84E
     * Extent: China - between 82°30'E and 85°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 28 (code 4516).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_84E = 'urn:ogc:def:crs:EPSG::4537';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 87E
     * Extent: China - between 85°30'E and 88°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 29 (code 4517).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_87E = 'urn:ogc:def:crs:EPSG::4538';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 90E
     * Extent: China - between 88°30'E and 91°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 30 (code 4518).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_90E = 'urn:ogc:def:crs:EPSG::4539';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 93E
     * Extent: China - between 91°30'E and 94°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 31 (code 4519).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_93E = 'urn:ogc:def:crs:EPSG::4540';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 96E
     * Extent: China - between 94°30'E and 97°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 32 (code 4520).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_96E = 'urn:ogc:def:crs:EPSG::4541';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger CM 99E
     * Extent: China - between 97°30'E and 100°30'E
     * Truncated form of CGCS2000 / 3-degree Gauss-Kruger zone 33 (code 4521).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_CM_99E = 'urn:ogc:def:crs:EPSG::4542';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 25
     * Extent: China - west of 76°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 75E (code 4534).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_25 = 'urn:ogc:def:crs:EPSG::4513';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 26
     * Extent: China - between 76°30'E and 79°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 78E (code 4535).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_26 = 'urn:ogc:def:crs:EPSG::4514';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 27
     * Extent: China - between 79°30'E and 82°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 81E (code 4536).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_27 = 'urn:ogc:def:crs:EPSG::4515';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 28
     * Extent: China - between 82°30'E and 85°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 84E (code 4537).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_28 = 'urn:ogc:def:crs:EPSG::4516';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 29
     * Extent: China - between 85°30'E and 88°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 87E (code 4538).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_29 = 'urn:ogc:def:crs:EPSG::4517';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 30
     * Extent: China - between 88°30'E and 91°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 90E (code 4539).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_30 = 'urn:ogc:def:crs:EPSG::4518';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 31
     * Extent: China - between 91°30'E and 94°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 93E (code 4540).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_31 = 'urn:ogc:def:crs:EPSG::4519';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 32
     * Extent: China - between 94°30'E and 97°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 96E (code 4541).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_32 = 'urn:ogc:def:crs:EPSG::4520';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 33
     * Extent: China - between 97°30'E and 100°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 99E (code 4542).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_33 = 'urn:ogc:def:crs:EPSG::4521';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 34
     * Extent: China - between 100°30'E and 103°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 102E (code 4543).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_34 = 'urn:ogc:def:crs:EPSG::4522';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 35
     * Extent: China - between 103°30'E and 106°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 105E (code 4544).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_35 = 'urn:ogc:def:crs:EPSG::4523';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 36
     * Extent: China - onshore between 106°30'E and 109°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 108E (code 4545).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_36 = 'urn:ogc:def:crs:EPSG::4524';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 37
     * Extent: China - onshore between 109°30'E and 112°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 111E (code 4546).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_37 = 'urn:ogc:def:crs:EPSG::4525';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 38
     * Extent: China - onshore between 112°30'E and 115°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 114E (code 4547).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_38 = 'urn:ogc:def:crs:EPSG::4526';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 39
     * Extent: China - onshore between 115°30'E and 118°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 117E (code 4548).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_39 = 'urn:ogc:def:crs:EPSG::4527';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 40
     * Extent: China - onshore between 118°30'E and 121°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 120E (code 4549).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_40 = 'urn:ogc:def:crs:EPSG::4528';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 41
     * Extent: China - onshore between 121°30'E and 124°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 123E (code 4550).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_41 = 'urn:ogc:def:crs:EPSG::4529';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 42
     * Extent: China - onshore between 124°30'E and 127°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 126E (code 4551).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_42 = 'urn:ogc:def:crs:EPSG::4530';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 43
     * Extent: China - between 127°30'E and 130°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 129E (code 4552).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_43 = 'urn:ogc:def:crs:EPSG::4531';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 44
     * Extent: China - between 130°30'E and 133°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 132E (code 4553).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_44 = 'urn:ogc:def:crs:EPSG::4532';

    /**
     * CGCS2000 / 3-degree Gauss-Kruger zone 45
     * Extent: China - east of 133°30'E
     * Also found with truncated false easting - see CGCS2000 / 3-degree Gauss-Kruger CM 135E (code 4554).
     */
    public const EPSG_CGCS2000_3_DEGREE_GAUSS_KRUGER_ZONE_45 = 'urn:ogc:def:crs:EPSG::4533';

    /**
     * CGCS2000 / Gauss-Kruger CM 105E
     * Extent: China between 102°E and 108°E
     * Truncated form of CGCS2000 / [6-degree] Gauss-Kruger zone 18 (code 4496).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_CM_105E = 'urn:ogc:def:crs:EPSG::4507';

    /**
     * CGCS2000 / Gauss-Kruger CM 111E
     * Extent: China between 108°E and 114°E
     * Truncated form of CGCS2000 / [6-degree] Gauss-Kruger zone 19 (code 4497).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_CM_111E = 'urn:ogc:def:crs:EPSG::4508';

    /**
     * CGCS2000 / Gauss-Kruger CM 117E
     * Extent: China between 114°E and 120°E
     * Truncated form of CGCS2000 / [6-degree] Gauss-Kruger zone 20 (code 4498).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_CM_117E = 'urn:ogc:def:crs:EPSG::4509';

    /**
     * CGCS2000 / Gauss-Kruger CM 123E
     * Extent: China between 120°E and 126°E
     * Truncated form of CGCS2000 / [6-degree] Gauss-Kruger zone 21 (code 4499).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_CM_123E = 'urn:ogc:def:crs:EPSG::4510';

    /**
     * CGCS2000 / Gauss-Kruger CM 129E
     * Extent: China between 126°E and 132°E
     * Truncated form of CGCS2000 / [6-degree] Gauss-Kruger zone 22 (code 4500).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_CM_129E = 'urn:ogc:def:crs:EPSG::4511';

    /**
     * CGCS2000 / Gauss-Kruger CM 135E
     * Extent: China - east of 132°E
     * Truncated form of CGCS2000 / [6-degree] Gauss-Kruger zone 23 (code 4501).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_CM_135E = 'urn:ogc:def:crs:EPSG::4512';

    /**
     * CGCS2000 / Gauss-Kruger CM 75E
     * Extent: China - west of 78°E
     * Truncated form of CGCS2000 / [6-degree] Gauss-Kruger zone 13 (code 4491).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_CM_75E = 'urn:ogc:def:crs:EPSG::4502';

    /**
     * CGCS2000 / Gauss-Kruger CM 81E
     * Extent: China - between 78°E and 84°E
     * Truncated form of CGCS2000 / [6-degree] Gauss-Kruger zone 14 (code 4492).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_CM_81E = 'urn:ogc:def:crs:EPSG::4503';

    /**
     * CGCS2000 / Gauss-Kruger CM 87E
     * Extent: China - between 84°E and 90°E
     * Truncated form of CGCS2000 / [6-degree] Gauss-Kruger zone 15 (code 4493).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_CM_87E = 'urn:ogc:def:crs:EPSG::4504';

    /**
     * CGCS2000 / Gauss-Kruger CM 93E
     * Extent: China - between 90°E and 96°E
     * Truncated form of CGCS2000 / [6-degree] Gauss-Kruger zone 16 (code 4494).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_CM_93E = 'urn:ogc:def:crs:EPSG::4505';

    /**
     * CGCS2000 / Gauss-Kruger CM 99E
     * Extent: China - between 96°E and 102°E
     * Truncated form of CGCS2000 / [6-degree] Gauss-Kruger zone 17 (code 4495).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_CM_99E = 'urn:ogc:def:crs:EPSG::4506';

    /**
     * CGCS2000 / Gauss-Kruger zone 13
     * Extent: China - west of 78°E
     * Also found with truncated false easting - see CGCS2000 / [6-degree] Gauss-Kruger CM 75E (code 4502).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_ZONE_13 = 'urn:ogc:def:crs:EPSG::4491';

    /**
     * CGCS2000 / Gauss-Kruger zone 14
     * Extent: China - between 78°E and 84°E
     * Also found with truncated false easting - see CGCS2000 / [6-degree] Gauss-Kruger CM 81E (code 4503).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_ZONE_14 = 'urn:ogc:def:crs:EPSG::4492';

    /**
     * CGCS2000 / Gauss-Kruger zone 15
     * Extent: China - between 84°E and 90°E
     * Also found with truncated false easting - see CGCS2000 / [6-degree] Gauss-Kruger CM 87E (code 4504).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_ZONE_15 = 'urn:ogc:def:crs:EPSG::4493';

    /**
     * CGCS2000 / Gauss-Kruger zone 16
     * Extent: China - between 90°E and 96°E
     * Also found with truncated false easting - see CGCS2000 / [6-degree] Gauss-Kruger CM 93E (code 4505).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_ZONE_16 = 'urn:ogc:def:crs:EPSG::4494';

    /**
     * CGCS2000 / Gauss-Kruger zone 17
     * Extent: China - between 96°E and 102°E
     * Also found with truncated false easting - see CGCS2000 / [6-degree] Gauss-Kruger CM 99E (code 4506).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_ZONE_17 = 'urn:ogc:def:crs:EPSG::4495';

    /**
     * CGCS2000 / Gauss-Kruger zone 18
     * Extent: China between 102°E and 108°E
     * Also found with truncated false easting - see CGCS2000 / [6-degree] Gauss-Kruger CM 105E (code 4507).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_ZONE_18 = 'urn:ogc:def:crs:EPSG::4496';

    /**
     * CGCS2000 / Gauss-Kruger zone 19
     * Extent: China between 108°E and 114°E
     * Also found with truncated false easting - see CGCS2000 / [6-degree] Gauss-Kruger CM 111E (code 4508).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_ZONE_19 = 'urn:ogc:def:crs:EPSG::4497';

    /**
     * CGCS2000 / Gauss-Kruger zone 20
     * Extent: China between 114°E and 120°E
     * Also found with truncated false easting - see CGCS2000 / [6-degree] Gauss-Kruger CM 117E (code 4509).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_ZONE_20 = 'urn:ogc:def:crs:EPSG::4498';

    /**
     * CGCS2000 / Gauss-Kruger zone 21
     * Extent: China between 120°E and 126°E
     * Also found with truncated false easting - see CGCS2000 / [6-degree] Gauss-Kruger CM 123E (code 4510).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_ZONE_21 = 'urn:ogc:def:crs:EPSG::4499';

    /**
     * CGCS2000 / Gauss-Kruger zone 22
     * Extent: China between 126°E and 132°E
     * Also found with truncated false easting - see CGCS2000 / [6-degree] Gauss-Kruger CM 129E (code 4511).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_ZONE_22 = 'urn:ogc:def:crs:EPSG::4500';

    /**
     * CGCS2000 / Gauss-Kruger zone 23
     * Extent: China - east of 132°E
     * Also found with truncated false easting - see CGCS2000 / [6-degree] Gauss-Kruger CM 135E (code 4512).
     */
    public const EPSG_CGCS2000_GAUSS_KRUGER_ZONE_23 = 'urn:ogc:def:crs:EPSG::4501';

    /**
     * CGRS93 / Cyprus Local Transverse Mercator
     * Extent: Cyprus - onshore.
     */
    public const EPSG_CGRS93_CYPRUS_LOCAL_TRANSVERSE_MERCATOR = 'urn:ogc:def:crs:EPSG::6312';

    /**
     * CH1903 (Bern) / LV03C
     * Extent: Liechtenstein; Switzerland
     * In Switzerland, replaced by CH1903 / LV03 (CRS code 21781). For use in Liechtenstein may be implemented through
     * Greenwich based equivalent CRS code 21782.
     */
    public const EPSG_CH1903_BERN_LV03C = 'urn:ogc:def:crs:EPSG::21780';

    /**
     * CH1903 / LV03
     * Extent: Liechtenstein; Switzerland
     * Replaces LV03C (CRS code 21780) in Switzerland, but used only occasionally in Liechtenstein. Replaced by CH1903+
     * / LV95 (CRS code 2056).
     */
    public const EPSG_CH1903_LV03 = 'urn:ogc:def:crs:EPSG::21781';

    /**
     * CH1903 / LV03C-G
     * Extent: Liechtenstein
     * Greenwich-based equivalent of LV03C (CRS code 21780).
     */
    public const EPSG_CH1903_LV03C_G = 'urn:ogc:def:crs:EPSG::21782';

    /**
     * CH1903+ / LV95
     * Extent: Liechtenstein; Switzerland
     * Replaces CH1903/LV03 (code 21781).
     */
    public const EPSG_CH1903_PLUS_LV95 = 'urn:ogc:def:crs:EPSG::2056';

    /**
     * Chos Malal 1914 / Argentina 2
     * Extent: Argentina - Mendoza and Neuquen provinces between 70°30'W and 67°30'W - Neuquen and Cuyo basins
     * Replaced by Campo Inchauspe / Argentina 2 (CRS code 22192) for topographic mapping, use for oil exploration and
     * production continues.
     */
    public const EPSG_CHOS_MALAL_1914_ARGENTINA_2 = 'urn:ogc:def:crs:EPSG::2081';

    /**
     * Chua / UTM zone 23S
     * Extent: Brazil - Distrito Federal.
     */
    public const EPSG_CHUA_UTM_ZONE_23S = 'urn:ogc:def:crs:EPSG::4071';

    /**
     * CI1971 / Chatham Islands Map Grid
     * Extent: New Zealand - Chatham Islands group - onshore
     * Replaced by CI1979 / CIMG (CRS code 5519).
     */
    public const EPSG_CI1971_CHATHAM_ISLANDS_MAP_GRID = 'urn:ogc:def:crs:EPSG::5518';

    /**
     * CI1979 / Chatham Islands Map Grid
     * Extent: New Zealand - Chatham Islands group - onshore
     * Replaces CI1971 / CIMG (CRS code 5518). Replaced by NZGD2000 / Chatham Islands TM 2000 (CRS code 3793).
     */
    public const EPSG_CI1979_CHATHAM_ISLANDS_MAP_GRID = 'urn:ogc:def:crs:EPSG::5519';

    /**
     * CNH22 Grid
     * Extent: UK - on or related to the rail route from Crewe via Chester to Holyhead
     * The CRS's definition through transformation ETRS89-GBR [OSNet v2009] to CNH22-IRF (1) (code 10192) and map
     * projection CNH22-LCC (code 10193) emulates the CNH22 Snake projection applied to ETRS89 as realized through
     * OSNet v2009. Also replaces CNH1_2019 and CNH3_2015.
     */
    public const EPSG_CNH22_GRID = 'urn:ogc:def:crs:EPSG::10194';

    /**
     * Combani 1950 / UTM zone 38S
     * Extent: Mayotte - onshore
     * Replaced by Cadastre 1997 / UTM zone 38S (CRS code 5879) for cadastral purposes only and by RGM04 / UTM zone 38S
     * (CRS code 4471) for all other purposes.
     */
    public const EPSG_COMBANI_1950_UTM_ZONE_38S = 'urn:ogc:def:crs:EPSG::2980';

    /**
     * Conakry 1905 / UTM zone 28N
     * Extent: Guinea - onshore west of 12°W
     * Replaced by Dabola 1981 / UTM zone 28 (EPSG code 3461).
     */
    public const EPSG_CONAKRY_1905_UTM_ZONE_28N = 'urn:ogc:def:crs:EPSG::31528';

    /**
     * Conakry 1905 / UTM zone 29N
     * Extent: Guinea - east of 12°W
     * Replaced by Dabola 1981 / UTM zone 29 (EPSG code 3462).
     */
    public const EPSG_CONAKRY_1905_UTM_ZONE_29N = 'urn:ogc:def:crs:EPSG::31529';

    /**
     * Corrego Alegre 1961 / UTM zone 21S
     * Extent: Brazil - west of 54°W and between 18°S and 27°30'S
     * Replaced by Corrego Alegre 1970-72 / UTM zone 21S (CRS code 22521).
     */
    public const EPSG_CORREGO_ALEGRE_1961_UTM_ZONE_21S = 'urn:ogc:def:crs:EPSG::5536';

    /**
     * Corrego Alegre 1961 / UTM zone 22S
     * Extent: Brazil - onshore between 54°W and 48°W and between 15°S and 27°30'S
     * Replaced by Corrego Alegre 1970-72 / UTM zone 22S (CRS code 22522).
     */
    public const EPSG_CORREGO_ALEGRE_1961_UTM_ZONE_22S = 'urn:ogc:def:crs:EPSG::5537';

    /**
     * Corrego Alegre 1961 / UTM zone 23S
     * Extent: Brazil - onshore between 48°W and 42°W and south of 15°S
     * Replaced by Corrego Alegre 1970-72 / UTM zone 23S (CRS code 22523).
     */
    public const EPSG_CORREGO_ALEGRE_1961_UTM_ZONE_23S = 'urn:ogc:def:crs:EPSG::5538';

    /**
     * Corrego Alegre 1961 / UTM zone 24S
     * Extent: Brazil - between 42°W and 36°W and south of 15°S, onshore
     * Replaced by Corrego Alegre 1970-72 / UTM zone 24S (CRS code 22524).
     */
    public const EPSG_CORREGO_ALEGRE_1961_UTM_ZONE_24S = 'urn:ogc:def:crs:EPSG::5539';

    /**
     * Corrego Alegre 1970-72 / UTM zone 21S
     * Extent: Brazil - west of 54°W and south of 18°S
     * Replaces Corrego Alegre 1961 / UTM zone 21S (CRS code 5536). Replaced by SAD69 / UTM zone 21S (CRS code 29191).
     */
    public const EPSG_CORREGO_ALEGRE_1970_72_UTM_ZONE_21S = 'urn:ogc:def:crs:EPSG::22521';

    /**
     * Corrego Alegre 1970-72 / UTM zone 22S
     * Extent: Brazil - onshore between 54°W and 48°W and between 15°S and 32°45'S
     * Replaces Corrego Alegre 1961 / UTM zone 22S (CRS code 5537). Replaced by SAD69 / UTM zone 22S (CRS code 29192).
     */
    public const EPSG_CORREGO_ALEGRE_1970_72_UTM_ZONE_22S = 'urn:ogc:def:crs:EPSG::22522';

    /**
     * Corrego Alegre 1970-72 / UTM zone 23S
     * Extent: Brazil - onshore between 48°W and 42°W and south of 15°S
     * Replaces Corrego Alegre 1961 / UTM zone 23S (CRS code 5538). Replaced by SAD69 / UTM zone 23S (CRS code 29193).
     */
    public const EPSG_CORREGO_ALEGRE_1970_72_UTM_ZONE_23S = 'urn:ogc:def:crs:EPSG::22523';

    /**
     * Corrego Alegre 1970-72 / UTM zone 24S
     * Extent: Brazil - between 42°W and 36°W, onshore
     * Replaces Corrego Alegre 1961 / UTM zone 24S (CRS code 5539). Replaced by SAD69 / UTM zone 24S (CRS code 29194).
     */
    public const EPSG_CORREGO_ALEGRE_1970_72_UTM_ZONE_24S = 'urn:ogc:def:crs:EPSG::22524';

    /**
     * Corrego Alegre 1970-72 / UTM zone 25S
     * Extent: Brazil - onshore east of 36°W
     * Replaced by SAD69 / UTM zone 25S (CRS code 29195).
     */
    public const EPSG_CORREGO_ALEGRE_1970_72_UTM_ZONE_25S = 'urn:ogc:def:crs:EPSG::22525';

    /**
     * County ST74
     * Extent: Sweden - Stockholm county. Municipalities of Botkyrka, Danderyd, Ekerö, Haninge, Huddinge, Järfälla,
     * Lidingö, Nacka, Nynäshamn, Salem, Sigtuna, Sollentuna, Solna, Stockholm and Sundbyberg
     * Simulation of engineering (regional) CRS through a Sweref-related projected CRS. Accuracy better than 0.05m when
     * used together with a Gtrans reprojection model otherwise not better than 0.1m. In Stockholm commune, replaces
     * ST74 (CRS code 3152).
     */
    public const EPSG_COUNTY_ST74 = 'urn:ogc:def:crs:EPSG::3854';

    /**
     * COV23 Grid
     * Extent: UK - in and around the area of Coventry city centre and the route to Birmingham airport
     * Defined through transformation ETRS89-GBR [OSNet v2009] to COV23-IRF (1) (code 10468) and map projection
     * COV23-TM (code 10470). Emulates the COV23 Snake projection applied to ETRS89 as realized through OSNet v2009.
     */
    public const EPSG_COV23_GRID = 'urn:ogc:def:crs:EPSG::10471';

    /**
     * CR05 / CRTM05
     * Extent: Costa Rica east of 86°30'W
     * Replaces Ocotepeque / Costa Rica Norte (CRS code 5456) and Ocotepeque / Costa Rica Sur (CRS code 5457) from
     * March 2007. Replaced by CR-SIRGAS epoch 2014.59 / CRTM05 (CRS code 8908) from April 2018.
     */
    public const EPSG_CR05_CRTM05 = 'urn:ogc:def:crs:EPSG::5367';

    /**
     * @deprecated use EPSG_CR_SIRGAS_EPOCH_2014_59_CRTM05 instead
     */
    public const EPSG_CR_SIRGAS_CRTM05 = 'urn:ogc:def:crs:EPSG::8908';

    /**
     * CR-SIRGAS epoch 2014.59 / CRTM05
     * Extent: Costa Rica - onshore
     * Replaces CR05 / CRTM05 (CRS code 5367) from April 2018.
     */
    public const EPSG_CR_SIRGAS_EPOCH_2014_59_CRTM05 = 'urn:ogc:def:crs:EPSG::8908';

    /**
     * CR-SIRGAS epoch 2014.59 / UTM zone 16N
     * Extent: Costa Rica - offshore Pacific ocean and onshore Coco Island
     * Replaces CR05 / CRTM05 (CRS code 5367) from April 2018.
     */
    public const EPSG_CR_SIRGAS_EPOCH_2014_59_UTM_ZONE_16N = 'urn:ogc:def:crs:EPSG::8909';

    /**
     * CR-SIRGAS epoch 2014.59 / UTM zone 17N
     * Extent: Costa Rica - offshore - Caribbean sea
     * Replaces CR05 / CRTM05 (CRS code 5367) from April 2018.
     */
    public const EPSG_CR_SIRGAS_EPOCH_2014_59_UTM_ZONE_17N = 'urn:ogc:def:crs:EPSG::8910';

    /**
     * @deprecated use EPSG_CR_SIRGAS_EPOCH_2014_59_UTM_ZONE_16N instead
     */
    public const EPSG_CR_SIRGAS_UTM_ZONE_16N = 'urn:ogc:def:crs:EPSG::8909';

    /**
     * @deprecated use EPSG_CR_SIRGAS_EPOCH_2014_59_UTM_ZONE_17N instead
     */
    public const EPSG_CR_SIRGAS_UTM_ZONE_17N = 'urn:ogc:def:crs:EPSG::8910';

    /**
     * CSG67 / UTM zone 21N
     * Extent: French Guiana - coastal area west of 54°W
     * Replaced by RGFG95 / UTM zone 21N (CRS code 3313).
     */
    public const EPSG_CSG67_UTM_ZONE_21N = 'urn:ogc:def:crs:EPSG::3312';

    /**
     * CSG67 / UTM zone 22N
     * Extent: French Guiana - coastal area east of 54°W
     * Replaced by RGFG95 / UTM zone 22N (CRS code 2972).
     */
    public const EPSG_CSG67_UTM_ZONE_22N = 'urn:ogc:def:crs:EPSG::2971';

    /**
     * CSRN2025 (NAD83 2011) / California Albers
     * Extent: USA - California
     * Replaces NAD83(2011) / California Albers (CRS code 6414) in California. Supersedes use of California Albers with
     * CSRS epoch 2017.5 (NAD83 2011) from 2025-06-15.
     */
    public const EPSG_CSRN2025_NAD83_2011_CALIFORNIA_ALBERS = 'urn:ogc:def:crs:EPSG::10917';

    /**
     * CSRN2025 (NAD83 2011) / California zone 1
     * Extent: USA - California - counties of Del Norte; Humboldt; Lassen; Modoc; Plumas; Shasta; Siskiyou; Tehama;
     * Trinity
     * Replaces NAD83(2011) / SPCS83 in California. Supersedes CSRS epoch 2017.5 (NAD83 2011) from 2025-06-15. State
     * law defines use of US survey feet: see CRS code 10911.
     */
    public const EPSG_CSRN2025_NAD83_2011_CALIFORNIA_ZONE_1 = 'urn:ogc:def:crs:EPSG::10921';

    /**
     * CSRN2025 (NAD83 2011) / California zone 1 (ftUS)
     * Extent: USA - California - counties of Del Norte; Humboldt; Lassen; Modoc; Plumas; Shasta; Siskiyou; Tehama;
     * Trinity
     * Replaces NAD83(2011) / SPCS83 in California. Supersedes CSRS epoch 2017.5 (NAD83 2011) from 2025-06-15. State
     * law defines use of US survey feet (this CRS): see CRS 10921 for metric definition.
     */
    public const EPSG_CSRN2025_NAD83_2011_CALIFORNIA_ZONE_1_FTUS = 'urn:ogc:def:crs:EPSG::10911';

    /**
     * CSRN2025 (NAD83 2011) / California zone 2
     * Extent: USA - California - counties of Alpine; Amador; Butte; Colusa; El Dorado; Glenn; Lake; Mendocino; Napa;
     * Nevada; Placer; Sacramento; Sierra; Solano; Sonoma; Sutter; Yolo; Yuba
     * Replaces NAD83(2011) / SPCS83 in California. Supersedes CSRS epoch 2017.5 (NAD83 2011) from 2025-06-15. State
     * law defines use of US survey feet: see CRS code 10912.
     */
    public const EPSG_CSRN2025_NAD83_2011_CALIFORNIA_ZONE_2 = 'urn:ogc:def:crs:EPSG::10922';

    /**
     * CSRN2025 (NAD83 2011) / California zone 2 (ftUS)
     * Extent: USA - California - counties of Alpine; Amador; Butte; Colusa; El Dorado; Glenn; Lake; Mendocino; Napa;
     * Nevada; Placer; Sacramento; Sierra; Solano; Sonoma; Sutter; Yolo; Yuba
     * Replaces NAD83(2011) / SPCS83 in California. Supersedes CSRS epoch 2017.5 (NAD83 2011) from 2025-06-15. State
     * law defines use of US survey feet (this CRS): see CRS 10922 for metric definition.
     */
    public const EPSG_CSRN2025_NAD83_2011_CALIFORNIA_ZONE_2_FTUS = 'urn:ogc:def:crs:EPSG::10912';

    /**
     * CSRN2025 (NAD83 2011) / California zone 3
     * Extent: USA - California - counties of Alameda; Calaveras; Contra Costa; Madera; Marin; Mariposa; Merced; Mono;
     * San Francisco; San Joaquin; San Mateo; Santa Clara; Santa Cruz; Stanislaus; Tuolumne
     * Replaces NAD83(2011) / SPCS83 in California. Supersedes CSRS epoch 2017.5 (NAD83 2011) from 2025-06-15. State
     * law defines use of US survey feet: see CRS code 10913.
     */
    public const EPSG_CSRN2025_NAD83_2011_CALIFORNIA_ZONE_3 = 'urn:ogc:def:crs:EPSG::10923';

    /**
     * CSRN2025 (NAD83 2011) / California zone 3 (ftUS)
     * Extent: USA - California - counties of Alameda; Calaveras; Contra Costa; Madera; Marin; Mariposa; Merced; Mono;
     * San Francisco; San Joaquin; San Mateo; Santa Clara; Santa Cruz; Stanislaus; Tuolumne
     * Replaces NAD83(2011) / SPCS83 in California. Supersedes CSRS epoch 2017.5 (NAD83 2011) from 2025-06-15. State
     * law defines use of US survey feet (this CRS): see CRS 10923 for metric definition.
     */
    public const EPSG_CSRN2025_NAD83_2011_CALIFORNIA_ZONE_3_FTUS = 'urn:ogc:def:crs:EPSG::10913';

    /**
     * CSRN2025 (NAD83 2011) / California zone 4
     * Extent: USA - California - counties of Fresno; Inyo; Kings; Monterey; San Benito; Tulare
     * Replaces NAD83(2011) / SPCS83 in California. Supersedes CSRS epoch 2017.5 (NAD83 2011) from 2025-06-15. State
     * law defines use of US survey feet: see CRS code 10914.
     */
    public const EPSG_CSRN2025_NAD83_2011_CALIFORNIA_ZONE_4 = 'urn:ogc:def:crs:EPSG::10924';

    /**
     * CSRN2025 (NAD83 2011) / California zone 4 (ftUS)
     * Extent: USA - California - counties of Fresno; Inyo; Kings; Monterey; San Benito; Tulare
     * Replaces NAD83(2011) / SPCS83 in California. Supersedes CSRS epoch 2017.5 (NAD83 2011) from 2025-06-15. State
     * law defines use of US survey feet (this CRS): see CRS 10924 for metric definition.
     */
    public const EPSG_CSRN2025_NAD83_2011_CALIFORNIA_ZONE_4_FTUS = 'urn:ogc:def:crs:EPSG::10914';

    /**
     * CSRN2025 (NAD83 2011) / California zone 5
     * Extent: USA - California - counties of Kern; Los Angeles; San Bernardino; San Luis Obispo; Santa Barbara;
     * Ventura
     * Replaces NAD83(2011) / SPCS83 in California. Supersedes CSRS epoch 2017.5 (NAD83 2011) from 2025-06-15. State
     * law defines use of US survey feet: see CRS code 10915.
     */
    public const EPSG_CSRN2025_NAD83_2011_CALIFORNIA_ZONE_5 = 'urn:ogc:def:crs:EPSG::10925';

    /**
     * CSRN2025 (NAD83 2011) / California zone 5 (ftUS)
     * Extent: USA - California - counties of Kern; Los Angeles; San Bernardino; San Luis Obispo; Santa Barbara;
     * Ventura
     * Replaces NAD83(2011) / SPCS83 in California. Supersedes CSRS epoch 2017.5 (NAD83 2011) from 2025-06-15. State
     * law defines use of US survey feet (this CRS): see CRS 10925 for metric definition.
     */
    public const EPSG_CSRN2025_NAD83_2011_CALIFORNIA_ZONE_5_FTUS = 'urn:ogc:def:crs:EPSG::10915';

    /**
     * CSRN2025 (NAD83 2011) / California zone 6
     * Extent: USA - California - counties of Imperial; Orange; Riverside; San Diego
     * Replaces NAD83(2011) / SPCS83 in California. Supersedes CSRS epoch 2017.5 (NAD83 2011) from 2025-06-15. State
     * law defines use of US survey feet: see CRS code 10916.
     */
    public const EPSG_CSRN2025_NAD83_2011_CALIFORNIA_ZONE_6 = 'urn:ogc:def:crs:EPSG::10926';

    /**
     * CSRN2025 (NAD83 2011) / California zone 6 (ftUS)
     * Extent: USA - California - counties of Imperial; Orange; Riverside; San Diego
     * Replaces NAD83(2011) / SPCS83 in California. Supersedes CSRS epoch 2017.5 (NAD83 2011) from 2025-06-15. State
     * law defines use of US survey feet (this CRS): see CRS 10926 for metric definition.
     */
    public const EPSG_CSRN2025_NAD83_2011_CALIFORNIA_ZONE_6_FTUS = 'urn:ogc:def:crs:EPSG::10916';

    /**
     * CSRN2025 (NAD83 2011) / UTM zone 10N
     * Extent: USA - California west of 120°W.
     */
    public const EPSG_CSRN2025_NAD83_2011_UTM_ZONE_10N = 'urn:ogc:def:crs:EPSG::26002';

    /**
     * CSRN2025 (NAD83 2011) / UTM zone 11N
     * Extent: USA - California east of 120°W.
     */
    public const EPSG_CSRN2025_NAD83_2011_UTM_ZONE_11N = 'urn:ogc:def:crs:EPSG::26003';

    /**
     * CWS13 Grid
     * Extent: UK - on or related to the rail route from from Chester via Wrexham to Shrewsbury
     * The CRS's definition through transformation ETRS89-GBR [OSNet v2009] to CWS13-IRF (1) (code 10197) and map
     * projection CWS13-TM (code 10198) emulates the CWS13 Snake projection applied to ETRS89 as realized through OSNet
     * v2009.
     */
    public const EPSG_CWS13_GRID = 'urn:ogc:def:crs:EPSG::10199';

    /**
     * Dabola 1981 / UTM zone 28N
     * Extent: Guinea - onshore west of 12°W
     * Replaces Conakry 1905 / UTM zone 28 (EPSG code 31528).
     */
    public const EPSG_DABOLA_1981_UTM_ZONE_28N = 'urn:ogc:def:crs:EPSG::3461';

    /**
     * Dabola 1981 / UTM zone 29N
     * Extent: Guinea - east of 12°W
     * Replaces Conakry 1905 / UTM zone 29 (EPSG code 31529).
     */
    public const EPSG_DABOLA_1981_UTM_ZONE_29N = 'urn:ogc:def:crs:EPSG::3462';

    /**
     * Dart+26 Grid
     * Extent: Ireland - on or related to the DART+ rail project from Dublin city centre to Drogheda, Greystones,
     * Hazelhatch and Kilcock
     * Defined through transformation ETRS89-IRE [ETRF2000] to Dart+26-IRF (1) (code 11462) and map projection
     * Dart+26-TM (code 11463). Emulates the Dart+26 Snake projection applied to ETRS89 as realized through Irenet
     * ETRF2000.
     */
    public const EPSG_DART_PLUS_26_GRID = 'urn:ogc:def:crs:EPSG::11464';

    /**
     * Datum 73 / Modified Portuguese Grid
     * Extent: Portugal - mainland - onshore
     * The projection parameters have been designed such that this CRS grid is almost the same as the Lisbon
     * (Lisbon)/Portuguese Grid (CRS code 20791).
     */
    public const EPSG_DATUM_73_MODIFIED_PORTUGUESE_GRID = 'urn:ogc:def:crs:EPSG::27493';

    /**
     * Datum 73 / UTM zone 29N
     * Extent: Portugal - mainland - onshore.
     */
    public const EPSG_DATUM_73_UTM_ZONE_29N = 'urn:ogc:def:crs:EPSG::27429';

    /**
     * DB_REF / 3-degree Gauss-Kruger zone 2 (E-N)
     * Extent: Germany - former West Germany onshore west of 7°30'E - states of Niedersachsen, Nordrhein-Westfalen,
     * Rheinland-Pfalz, Saarland.
     */
    public const EPSG_DB_REF_3_DEGREE_GAUSS_KRUGER_ZONE_2_E_N = 'urn:ogc:def:crs:EPSG::5682';

    /**
     * DB_REF / 3-degree Gauss-Kruger zone 3 (E-N)
     * Extent: Germany - onshore between 7°30'E and 10°30'E.
     */
    public const EPSG_DB_REF_3_DEGREE_GAUSS_KRUGER_ZONE_3_E_N = 'urn:ogc:def:crs:EPSG::5683';

    /**
     * DB_REF / 3-degree Gauss-Kruger zone 4 (E-N)
     * Extent: Germany - onshore between 10°30'E and 13°30'E.
     */
    public const EPSG_DB_REF_3_DEGREE_GAUSS_KRUGER_ZONE_4_E_N = 'urn:ogc:def:crs:EPSG::5684';

    /**
     * DB_REF / 3-degree Gauss-Kruger zone 5 (E-N)
     * Extent: Germany - onshore east of 13°30'E.
     */
    public const EPSG_DB_REF_3_DEGREE_GAUSS_KRUGER_ZONE_5_E_N = 'urn:ogc:def:crs:EPSG::5685';

    /**
     * Dealul Piscului 1930 / Stereo 33
     * Extent: Romania - onshore
     * Replaced by Stereo 70 system (ProjCRS code 3844).
     */
    public const EPSG_DEALUL_PISCULUI_1930_STEREO_33 = 'urn:ogc:def:crs:EPSG::31600';

    /**
     * Deir ez Zor / Levant Stereographic
     * Extent: Lebanon - onshore. Syrian Arab Republic - onshore
     * Used prior to World War II.
     */
    public const EPSG_DEIR_EZ_ZOR_LEVANT_STEREOGRAPHIC = 'urn:ogc:def:crs:EPSG::22780';

    /**
     * Deir ez Zor / Levant Zone
     * Extent: Lebanon - onshore. Syrian Arab Republic - onshore
     * Replaced by Deir ez Zor / Syria Lambert (EPSG code 22770) from 1973.
     */
    public const EPSG_DEIR_EZ_ZOR_LEVANT_ZONE = 'urn:ogc:def:crs:EPSG::22700';

    /**
     * Deir ez Zor / Syria Lambert
     * Extent: Lebanon - onshore. Syrian Arab Republic - onshore
     * Replaces Deir ez Zor / Levant zone (EPSG code 22700) from 1973.
     */
    public const EPSG_DEIR_EZ_ZOR_SYRIA_LAMBERT = 'urn:ogc:def:crs:EPSG::22770';

    /**
     * DGN95 / Indonesia TM-3 zone 46.2
     * Extent: Indonesia - onshore west of 96°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_46_2 = 'urn:ogc:def:crs:EPSG::23830';

    /**
     * DGN95 / Indonesia TM-3 zone 47.1
     * Extent: Indonesia - onshore between 96°E and 99°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_47_1 = 'urn:ogc:def:crs:EPSG::23831';

    /**
     * DGN95 / Indonesia TM-3 zone 47.2
     * Extent: Indonesia - onshore between 99°E and 102°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_47_2 = 'urn:ogc:def:crs:EPSG::23832';

    /**
     * DGN95 / Indonesia TM-3 zone 48.1
     * Extent: Indonesia - onshore between 102°E and 105°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_48_1 = 'urn:ogc:def:crs:EPSG::23833';

    /**
     * DGN95 / Indonesia TM-3 zone 48.2
     * Extent: Indonesia - onshore between 105°E and 108°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_48_2 = 'urn:ogc:def:crs:EPSG::23834';

    /**
     * DGN95 / Indonesia TM-3 zone 49.1
     * Extent: Indonesia - onshore between 108°E and 111°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_49_1 = 'urn:ogc:def:crs:EPSG::23835';

    /**
     * DGN95 / Indonesia TM-3 zone 49.2
     * Extent: Indonesia - onshore between 111°E and 114°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_49_2 = 'urn:ogc:def:crs:EPSG::23836';

    /**
     * DGN95 / Indonesia TM-3 zone 50.1
     * Extent: Indonesia - onshore between 114°E and 117°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_50_1 = 'urn:ogc:def:crs:EPSG::23837';

    /**
     * DGN95 / Indonesia TM-3 zone 50.2
     * Extent: Indonesia - onshore between 117°E and 120°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_50_2 = 'urn:ogc:def:crs:EPSG::23838';

    /**
     * DGN95 / Indonesia TM-3 zone 51.1
     * Extent: Indonesia - onshore between 120°E and 123°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_51_1 = 'urn:ogc:def:crs:EPSG::23839';

    /**
     * DGN95 / Indonesia TM-3 zone 51.2
     * Extent: Indonesia - onshore between 123°E and 126°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_51_2 = 'urn:ogc:def:crs:EPSG::23840';

    /**
     * DGN95 / Indonesia TM-3 zone 52.1
     * Extent: Indonesia - onshore between 126°E and 129°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_52_1 = 'urn:ogc:def:crs:EPSG::23841';

    /**
     * DGN95 / Indonesia TM-3 zone 52.2
     * Extent: Indonesia - onshore between 129°E and 132°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_52_2 = 'urn:ogc:def:crs:EPSG::23842';

    /**
     * DGN95 / Indonesia TM-3 zone 53.1
     * Extent: Indonesia - onshore between 132°E and 135°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_53_1 = 'urn:ogc:def:crs:EPSG::23843';

    /**
     * DGN95 / Indonesia TM-3 zone 53.2
     * Extent: Indonesia - onshore between 135°E and 138°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_53_2 = 'urn:ogc:def:crs:EPSG::23844';

    /**
     * DGN95 / Indonesia TM-3 zone 54.1
     * Extent: Indonesia - onshore east of 138°E
     * Used by BPN for large scale (1:10,000 and greater) land use mapping.
     */
    public const EPSG_DGN95_INDONESIA_TM_3_ZONE_54_1 = 'urn:ogc:def:crs:EPSG::23845';

    /**
     * DGN95 / UTM zone 46N
     * Extent: Indonesia - north of equator and west of 96°E
     * Replaces ID74 / UTM zone 46N.
     */
    public const EPSG_DGN95_UTM_ZONE_46N = 'urn:ogc:def:crs:EPSG::23866';

    /**
     * DGN95 / UTM zone 47N
     * Extent: Indonesia - north of equator and between 96°E and 102°E
     * Replaces ID74 / UTM zone 47N.
     */
    public const EPSG_DGN95_UTM_ZONE_47N = 'urn:ogc:def:crs:EPSG::23867';

    /**
     * DGN95 / UTM zone 47S
     * Extent: Indonesia - south of equator and between 96°E and 102°E
     * Replaces ID74 / UTM zone 47S.
     */
    public const EPSG_DGN95_UTM_ZONE_47S = 'urn:ogc:def:crs:EPSG::23877';

    /**
     * DGN95 / UTM zone 48N
     * Extent: Indonesia - north of equator and between 102°E and 108°E
     * Replaces ID74 / UTM zone 48N.
     */
    public const EPSG_DGN95_UTM_ZONE_48N = 'urn:ogc:def:crs:EPSG::23868';

    /**
     * DGN95 / UTM zone 48S
     * Extent: Indonesia - south of equator and between 102°E and 108°E
     * Replaces ID74 / UTM zone 48S.
     */
    public const EPSG_DGN95_UTM_ZONE_48S = 'urn:ogc:def:crs:EPSG::23878';

    /**
     * DGN95 / UTM zone 49N
     * Extent: Indonesia - north of equator and between 108°E and 114°E
     * Replaces ID74 / UTM zone 49N.
     */
    public const EPSG_DGN95_UTM_ZONE_49N = 'urn:ogc:def:crs:EPSG::23869';

    /**
     * DGN95 / UTM zone 49S
     * Extent: Indonesia - south of equator and between 108°E and 114°E
     * Replaces ID74 / UTM zone 49S.
     */
    public const EPSG_DGN95_UTM_ZONE_49S = 'urn:ogc:def:crs:EPSG::23879';

    /**
     * DGN95 / UTM zone 50N
     * Extent: Indonesia - north of equator and between 114°E and 120°E
     * Replaces ID74 / UTM zone 50N.
     */
    public const EPSG_DGN95_UTM_ZONE_50N = 'urn:ogc:def:crs:EPSG::23870';

    /**
     * DGN95 / UTM zone 50S
     * Extent: Indonesia - south of equator and between 114°E and 120°E
     * Replaces ID74 / UTM zone 50S.
     */
    public const EPSG_DGN95_UTM_ZONE_50S = 'urn:ogc:def:crs:EPSG::23880';

    /**
     * DGN95 / UTM zone 51N
     * Extent: Indonesia - north of equator and between 120°E and 126°E
     * Replaces ID74 / UTM zone 51N.
     */
    public const EPSG_DGN95_UTM_ZONE_51N = 'urn:ogc:def:crs:EPSG::23871';

    /**
     * DGN95 / UTM zone 51S
     * Extent: Indonesia - south of equator and between 120°E and 126°E
     * Replaces ID74 / UTM zone 51S.
     */
    public const EPSG_DGN95_UTM_ZONE_51S = 'urn:ogc:def:crs:EPSG::23881';

    /**
     * DGN95 / UTM zone 52N
     * Extent: Indonesia - north of equator and between 126°E and 132°E
     * Replaces ID74 / UTM zone 52N.
     */
    public const EPSG_DGN95_UTM_ZONE_52N = 'urn:ogc:def:crs:EPSG::23872';

    /**
     * DGN95 / UTM zone 52S
     * Extent: Indonesia - south of equator and between 126°E and 132°E
     * Replaces ID74 / UTM zone 52S.
     */
    public const EPSG_DGN95_UTM_ZONE_52S = 'urn:ogc:def:crs:EPSG::23882';

    /**
     * DGN95 / UTM zone 53S
     * Extent: Indonesia - south of equator and between 132°E and 138°E
     * Replaces ID74 / UTM zone 53S.
     */
    public const EPSG_DGN95_UTM_ZONE_53S = 'urn:ogc:def:crs:EPSG::23883';

    /**
     * DGN95 / UTM zone 54S
     * Extent: Indonesia - south of equator and east of 138°E
     * Replaces ID74 / UTM zone 54S.
     */
    public const EPSG_DGN95_UTM_ZONE_54S = 'urn:ogc:def:crs:EPSG::23884';

    /**
     * DHDN / 3-degree Gauss-Kruger zone 1
     * Extent: Germany - offshore North Sea west of 4°30'E
     * See CRS code 5680 for variant with axes order reversed to easting before northing for use in GIS applications.
     */
    public const EPSG_DHDN_3_DEGREE_GAUSS_KRUGER_ZONE_1 = 'urn:ogc:def:crs:EPSG::5520';

    /**
     * DHDN / 3-degree Gauss-Kruger zone 1 (E-N)
     * Extent: Germany - offshore North Sea west of 4°30'E
     * DHDN / 3-degree Gauss-Kruger zone 1 (CRS code 5520) but with axis order reversed (and axis abbreviations
     * changed) for GIS applications.
     */
    public const EPSG_DHDN_3_DEGREE_GAUSS_KRUGER_ZONE_1_E_N = 'urn:ogc:def:crs:EPSG::5680';

    /**
     * DHDN / 3-degree Gauss-Kruger zone 2
     * Extent: Germany - former West Germany onshore west of 7°30'E - states of Niedersachsen, Nordrhein-Westfalen,
     * Rheinland-Pfalz, Saarland
     * Zone width 3 degrees. Also used offshore between 4.5°E and 7.5°E by State Geological Surveys. Not used
     * offshore in oil industry. See CRS code 5676 for variant with axes order reversed to easting before northing for
     * use in GIS applications.
     */
    public const EPSG_DHDN_3_DEGREE_GAUSS_KRUGER_ZONE_2 = 'urn:ogc:def:crs:EPSG::31466';

    /**
     * DHDN / 3-degree Gauss-Kruger zone 2 (E-N)
     * Extent: Germany - former West Germany onshore west of 7°30'E - states of Niedersachsen, Nordrhein-Westfalen,
     * Rheinland-Pfalz, Saarland
     * DHDN / 3-degree Gauss-Kruger zone 2 (CRS code 31466) but with axis order reversed (and axis abbreviations
     * changed) for GIS applications.
     */
    public const EPSG_DHDN_3_DEGREE_GAUSS_KRUGER_ZONE_2_E_N = 'urn:ogc:def:crs:EPSG::5676';

    /**
     * DHDN / 3-degree Gauss-Kruger zone 3
     * Extent: Germany - former West Germany onshore between 7°30'E and 10°30'E - states of Baden-Wurtemberg, Bayern,
     * Bremen, Hamberg, Hessen, Niedersachsen, Nordrhein-Westfalen, Rhineland-Pfalz, Schleswig-Holstein
     * Zone width 3 degrees. Also used offshore by State Geological Surveys. Not used offshore in oil industry. See CRS
     * code 5677 for variant with axes order reversed to easting before northing for use in GIS applications.
     */
    public const EPSG_DHDN_3_DEGREE_GAUSS_KRUGER_ZONE_3 = 'urn:ogc:def:crs:EPSG::31467';

    /**
     * DHDN / 3-degree Gauss-Kruger zone 3 (E-N)
     * Extent: Germany - former West Germany onshore between 7°30'E and 10°30'E - states of Baden-Wurtemberg, Bayern,
     * Bremen, Hamberg, Hessen, Niedersachsen, Nordrhein-Westfalen, Rhineland-Pfalz, Schleswig-Holstein
     * DHDN / 3-degree Gauss-Kruger zone 3 (CRS code 31467) but with axis order reversed (and axis abbreviations
     * changed) for GIS applications.
     */
    public const EPSG_DHDN_3_DEGREE_GAUSS_KRUGER_ZONE_3_E_N = 'urn:ogc:def:crs:EPSG::5677';

    /**
     * DHDN / 3-degree Gauss-Kruger zone 4
     * Extent: Germany - former West Germany onshore between 10°30'E and 13°30'E - states of Bayern, Berlin,
     * Niedersachsen, Schleswig-Holstein
     * Zone width 3 degrees. Also used offshore by State Geological Surveys. Not used offshore in oil industry. See CRS
     * code 5678 for variant with axes order reversed to easting before northing for use in GIS applications.
     */
    public const EPSG_DHDN_3_DEGREE_GAUSS_KRUGER_ZONE_4 = 'urn:ogc:def:crs:EPSG::31468';

    /**
     * DHDN / 3-degree Gauss-Kruger zone 4 (E-N)
     * Extent: Germany - former West Germany onshore between 10°30'E and 13°30'E - states of Bayern, Berlin,
     * Niedersachsen, Schleswig-Holstein
     * DHDN / 3-degree Gauss-Kruger zone 4 (CRS code 31468) but with axis order reversed (and axis abbreviations
     * changed) for GIS applications.
     */
    public const EPSG_DHDN_3_DEGREE_GAUSS_KRUGER_ZONE_4_E_N = 'urn:ogc:def:crs:EPSG::5678';

    /**
     * DHDN / 3-degree Gauss-Kruger zone 5
     * Extent: Germany - former West Germany onshore east of 13°30'E - state of Bayern
     * Zone width 3 degrees. Also used offshore by State Geological Surveys. Not used offshore in oil industry. See CRS
     * code 5679 for variant with axes order reversed to easting before northing for use in GIS applications.
     */
    public const EPSG_DHDN_3_DEGREE_GAUSS_KRUGER_ZONE_5 = 'urn:ogc:def:crs:EPSG::31469';

    /**
     * DHDN / 3-degree Gauss-Kruger zone 5 (E-N)
     * Extent: Germany - former West Germany onshore east of 13°30'E - state of Bayern
     * DHDN / 3-degree Gauss-Kruger zone 5 (CRS code 31469) but with axis order reversed (and axis abbreviations
     * changed) for GIS applications.
     */
    public const EPSG_DHDN_3_DEGREE_GAUSS_KRUGER_ZONE_5_E_N = 'urn:ogc:def:crs:EPSG::5679';

    /**
     * DHDN / Soldner Berlin
     * Extent: Germany - Berlin.
     */
    public const EPSG_DHDN_SOLDNER_BERLIN = 'urn:ogc:def:crs:EPSG::3068';

    /**
     * DIBA15 Grid
     * Extent: UK - on or related to the rail route from Didcot to Banbury
     * Defined through transformation ETRS89-GBR [OSNet v2009] to DIBA15-IRF (1) (code 10205) and map projection
     * DIBA15-TM (code 10206). Emulates the DIBA15 Snake projection applied to ETRS89 as realized through OSNet v2009.
     * Originally referred to as the DIDBAN15 Grid.
     */
    public const EPSG_DIBA15_GRID = 'urn:ogc:def:crs:EPSG::10207';

    /**
     * Dominica 1945 / British West Indies Grid
     * Extent: Dominica - onshore.
     */
    public const EPSG_DOMINICA_1945_BRITISH_WEST_INDIES_GRID = 'urn:ogc:def:crs:EPSG::2002';

    /**
     * DoPw22 Grid
     * Extent: UK - on or related to the rail route from Dovey Junction to Pwllheli
     * Defined through transformation ETRS89-GBR [OSNet v2009] to DoPw22-IRF (1) (code 10181) and map projection
     * DoPw22-TM (code 10182). Emulates the DoPw22 Snake projection applied to ETRS89 as realized through OSNet v2009.
     */
    public const EPSG_DOPW22_GRID = 'urn:ogc:def:crs:EPSG::10183';

    /**
     * Douala 1948 / AEF west
     * Extent: Cameroon - coastal area
     * Replaced by Manoca 1962 / UTM zone 32N (code 2215).
     */
    public const EPSG_DOUALA_1948_AEF_WEST = 'urn:ogc:def:crs:EPSG::3119';

    /**
     * DrukRef23 / BNG2023
     * Extent: Bhutan.
     */
    public const EPSG_DRUKREF23_BNG2023 = 'urn:ogc:def:crs:EPSG::11341';

    /**
     * DRUKREF 03 / Bhutan National Grid
     * Extent: Bhutan.
     */
    public const EPSG_DRUKREF_03_BHUTAN_NATIONAL_GRID = 'urn:ogc:def:crs:EPSG::5266';

    /**
     * DRUKREF 03 / Bumthang TM
     * Extent: Bhutan - Bumthang district.
     */
    public const EPSG_DRUKREF_03_BUMTHANG_TM = 'urn:ogc:def:crs:EPSG::5292';

    /**
     * DRUKREF 03 / Chhukha TM
     * Extent: Bhutan - Chhukha district.
     */
    public const EPSG_DRUKREF_03_CHHUKHA_TM = 'urn:ogc:def:crs:EPSG::5293';

    /**
     * DRUKREF 03 / Dagana TM
     * Extent: Bhutan - Dagana district.
     */
    public const EPSG_DRUKREF_03_DAGANA_TM = 'urn:ogc:def:crs:EPSG::5294';

    /**
     * DRUKREF 03 / Gasa TM
     * Extent: Bhutan - Gasa district.
     */
    public const EPSG_DRUKREF_03_GASA_TM = 'urn:ogc:def:crs:EPSG::5295';

    /**
     * DRUKREF 03 / Ha TM
     * Extent: Bhutan - Ha district.
     */
    public const EPSG_DRUKREF_03_HA_TM = 'urn:ogc:def:crs:EPSG::5296';

    /**
     * DRUKREF 03 / Lhuentse TM
     * Extent: Bhutan - Lhuentse district.
     */
    public const EPSG_DRUKREF_03_LHUENTSE_TM = 'urn:ogc:def:crs:EPSG::5297';

    /**
     * DRUKREF 03 / Mongar TM
     * Extent: Bhutan - Mongar district.
     */
    public const EPSG_DRUKREF_03_MONGAR_TM = 'urn:ogc:def:crs:EPSG::5298';

    /**
     * DRUKREF 03 / Paro TM
     * Extent: Bhutan - Paro district.
     */
    public const EPSG_DRUKREF_03_PARO_TM = 'urn:ogc:def:crs:EPSG::5299';

    /**
     * DRUKREF 03 / Pemagatshel TM
     * Extent: Bhutan - Pemagatshel district.
     */
    public const EPSG_DRUKREF_03_PEMAGATSHEL_TM = 'urn:ogc:def:crs:EPSG::5300';

    /**
     * DRUKREF 03 / Punakha TM
     * Extent: Bhutan - Punakha district.
     */
    public const EPSG_DRUKREF_03_PUNAKHA_TM = 'urn:ogc:def:crs:EPSG::5301';

    /**
     * DRUKREF 03 / Samdrup Jongkhar TM
     * Extent: Bhutan - Samdrup Jongkhar district.
     */
    public const EPSG_DRUKREF_03_SAMDRUP_JONGKHAR_TM = 'urn:ogc:def:crs:EPSG::5302';

    /**
     * DRUKREF 03 / Samtse TM
     * Extent: Bhutan - Samtse district.
     */
    public const EPSG_DRUKREF_03_SAMTSE_TM = 'urn:ogc:def:crs:EPSG::5303';

    /**
     * DRUKREF 03 / Sarpang TM
     * Extent: Bhutan - Sarpang district.
     */
    public const EPSG_DRUKREF_03_SARPANG_TM = 'urn:ogc:def:crs:EPSG::5304';

    /**
     * DRUKREF 03 / Thimphu TM
     * Extent: Bhutan - Thimphu district.
     */
    public const EPSG_DRUKREF_03_THIMPHU_TM = 'urn:ogc:def:crs:EPSG::5305';

    /**
     * DRUKREF 03 / Trashigang TM
     * Extent: Bhutan - Trashigang district.
     */
    public const EPSG_DRUKREF_03_TRASHIGANG_TM = 'urn:ogc:def:crs:EPSG::5306';

    /**
     * DRUKREF 03 / Trongsa TM
     * Extent: Bhutan - Trongsa district.
     */
    public const EPSG_DRUKREF_03_TRONGSA_TM = 'urn:ogc:def:crs:EPSG::5307';

    /**
     * DRUKREF 03 / Tsirang TM
     * Extent: Bhutan - Tsirang district.
     */
    public const EPSG_DRUKREF_03_TSIRANG_TM = 'urn:ogc:def:crs:EPSG::5308';

    /**
     * DRUKREF 03 / Wangdue Phodrang TM
     * Extent: Bhutan - Wangdue Phodrang district.
     */
    public const EPSG_DRUKREF_03_WANGDUE_PHODRANG_TM = 'urn:ogc:def:crs:EPSG::5309';

    /**
     * DRUKREF 03 / Yangtse TM
     * Extent: Bhutan - Yangtse district.
     */
    public const EPSG_DRUKREF_03_YANGTSE_TM = 'urn:ogc:def:crs:EPSG::5310';

    /**
     * DRUKREF 03 / Zhemgang TM
     * Extent: Bhutan - Zhemgang district.
     */
    public const EPSG_DRUKREF_03_ZHEMGANG_TM = 'urn:ogc:def:crs:EPSG::5311';

    /**
     * EBBWV14 Grid
     * Extent: UK - on or related to the rail route from Newport (Park Junction) to Ebbw Vale
     * Defined through transformation ETRS89-GBR [OSNet v2009] to EBBWV14-IRF (1) (code 9941) and map projection
     * EBBWV14-TM (code 9942). Emulates the EBBWV14 Snake projection applied to ETRS89 as realized through OSNet v2009.
     */
    public const EPSG_EBBWV14_GRID = 'urn:ogc:def:crs:EPSG::9943';

    /**
     * ECML14 Grid
     * Extent: UK - on or related to the east coast mainline rail route from London (Kings Cross) via Newcastle to
     * Edinburgh
     * Defined through transformation ETRS89-GBR [OSNet v2009] to ECML14-IRF (1) (code 10624) and map projection
     * ECML14-TM (code 10625). Emulates the ECML14 Snake projection applied to ETRS89 as realized through OSNet v2009.
     */
    public const EPSG_ECML14_GRID = 'urn:ogc:def:crs:EPSG::10626';

    /**
     * ECML14_NB Grid
     * Extent: UK - on or related to rail routes from Newcastle Central to Ashington via Benton North Junction, and the
     * section from Bedlington to Morpeth
     * The CRS's definition through transformation ETRS89-GBR [OSNet v2009] to ECML14_NB-IRF (1) (code 9759) and map
     * projection ECML14_NB-TM (code 9760) emulates the ECML14_NB Snake projection applied to ETRS89 as realized
     * through OSNet v2009.
     */
    public const EPSG_ECML14_NB_GRID = 'urn:ogc:def:crs:EPSG::9761';

    /**
     * ED50 / 3-degree Gauss-Kruger zone 10
     * Extent: Turkey - between 28°30'E and 31°30'E, onshore
     * Also found with truncated false easting - see ED50 / TM30 (code 2320).
     */
    public const EPSG_ED50_3_DEGREE_GAUSS_KRUGER_ZONE_10 = 'urn:ogc:def:crs:EPSG::2207';

    /**
     * ED50 / 3-degree Gauss-Kruger zone 11
     * Extent: Turkey - between 31°30'E and 34°30'E, onshore
     * Also found with truncated false easting - see ED50 / TM33 (code 2321).
     */
    public const EPSG_ED50_3_DEGREE_GAUSS_KRUGER_ZONE_11 = 'urn:ogc:def:crs:EPSG::2208';

    /**
     * ED50 / 3-degree Gauss-Kruger zone 12
     * Extent: Turkey - between 34°30'E and 37°30'E, onshore
     * Also found with truncated false easting - see ED50 / TM36 (code 2322).
     */
    public const EPSG_ED50_3_DEGREE_GAUSS_KRUGER_ZONE_12 = 'urn:ogc:def:crs:EPSG::2209';

    /**
     * ED50 / 3-degree Gauss-Kruger zone 13
     * Extent: Turkey - between 37°30'E and 40°30'E, onshore
     * Also found with truncated false easting - see ED50 / TM39 (code 2323).
     */
    public const EPSG_ED50_3_DEGREE_GAUSS_KRUGER_ZONE_13 = 'urn:ogc:def:crs:EPSG::2210';

    /**
     * ED50 / 3-degree Gauss-Kruger zone 14
     * Extent: Turkey - between 40°30'E and 43°30'E, onshore
     * Also found with truncated false easting - see ED50 / TM42 (code 2324).
     */
    public const EPSG_ED50_3_DEGREE_GAUSS_KRUGER_ZONE_14 = 'urn:ogc:def:crs:EPSG::2211';

    /**
     * ED50 / 3-degree Gauss-Kruger zone 15
     * Extent: Turkey - east of 43°30'E
     * Also found with truncated false easting - see ED50 / TM45 (code 2325).
     */
    public const EPSG_ED50_3_DEGREE_GAUSS_KRUGER_ZONE_15 = 'urn:ogc:def:crs:EPSG::2212';

    /**
     * ED50 / 3-degree Gauss-Kruger zone 9
     * Extent: Turkey - west of 28°30'E, onshore
     * Also found with truncated false easting - see ED50 / TM27 (code 2319).
     */
    public const EPSG_ED50_3_DEGREE_GAUSS_KRUGER_ZONE_9 = 'urn:ogc:def:crs:EPSG::2206';

    /**
     * ED50(ED77) / UTM zone 38N
     * Extent: Iran - west of 48°E.
     */
    public const EPSG_ED50_ED77_UTM_ZONE_38N = 'urn:ogc:def:crs:EPSG::2058';

    /**
     * ED50(ED77) / UTM zone 39N
     * Extent: Iran between 48°E and 54°E.
     */
    public const EPSG_ED50_ED77_UTM_ZONE_39N = 'urn:ogc:def:crs:EPSG::2059';

    /**
     * ED50(ED77) / UTM zone 40N
     * Extent: Iran - onshore between 54°E and 60°E, Gulf offshore between of 54°E and Strait of Hormuz.
     */
    public const EPSG_ED50_ED77_UTM_ZONE_40N = 'urn:ogc:def:crs:EPSG::2060';

    /**
     * ED50(ED77) / UTM zone 41N
     * Extent: Iran - onshore east of 60°E.
     */
    public const EPSG_ED50_ED77_UTM_ZONE_41N = 'urn:ogc:def:crs:EPSG::2061';

    /**
     * ED50 / Iraq National Grid
     * Extent: Iraq - onshore.
     */
    public const EPSG_ED50_IRAQ_NATIONAL_GRID = 'urn:ogc:def:crs:EPSG::3893';

    /**
     * ED50 / Jordan TM
     * Extent: Jordan
     * Information has not been confirmed by National Mapping Agency.
     */
    public const EPSG_ED50_JORDAN_TM = 'urn:ogc:def:crs:EPSG::3066';

    /**
     * ED50 / SPBA LCC
     * Extent: Europe - South Permian basin.
     */
    public const EPSG_ED50_SPBA_LCC = 'urn:ogc:def:crs:EPSG::5643';

    /**
     * ED50 / TM27
     * Extent: Turkey - west of 28°30'E, onshore
     * Also found with zone number prefix to false easting - see ED50 / 3-degree Gauss-Kruger zone 9 (code 2206).
     */
    public const EPSG_ED50_TM27 = 'urn:ogc:def:crs:EPSG::2319';

    /**
     * ED50 / TM30
     * Extent: Turkey - between 28°30'E and 31°30'E, onshore
     * Also found with zone number prefix to false easting - see ED50 / 3-degree Gauss-Kruger zone 10 (code 2207).
     */
    public const EPSG_ED50_TM30 = 'urn:ogc:def:crs:EPSG::2320';

    /**
     * ED50 / TM33
     * Extent: Turkey - between 31°30'E and 34°30'E, onshore
     * Also found with zone number prefix to false easting - see ED50 / 3-degree Gauss-Kruger zone 11 (code 2208).
     */
    public const EPSG_ED50_TM33 = 'urn:ogc:def:crs:EPSG::2321';

    /**
     * ED50 / TM36
     * Extent: Turkey - between 34°30'E and 37°30'E, onshore
     * Also found with zone number prefix to false easting - see ED50 / 3-degree Gauss-Kruger zone 12 (code 2209).
     */
    public const EPSG_ED50_TM36 = 'urn:ogc:def:crs:EPSG::2322';

    /**
     * ED50 / TM39
     * Extent: Turkey - between 37°30'E and 40°30'E, onshore
     * Also found with zone number prefix to false easting - see ED50 / 3-degree Gauss-Kruger zone 13 (code 2210).
     */
    public const EPSG_ED50_TM39 = 'urn:ogc:def:crs:EPSG::2323';

    /**
     * ED50 / TM42
     * Extent: Turkey - between 40°30'E and 43°30'E, onshore
     * Also found with zone number prefix to false easting - see ED50 / 3-degree Gauss-Kruger zone 14 (code 2211).
     */
    public const EPSG_ED50_TM42 = 'urn:ogc:def:crs:EPSG::2324';

    /**
     * ED50 / TM45
     * Extent: Turkey - east of 43°30'E
     * Also found with zone number prefix to false easting - see ED50 / 3-degree Gauss-Kruger zone 15 (code 2212).
     */
    public const EPSG_ED50_TM45 = 'urn:ogc:def:crs:EPSG::2325';

    /**
     * ED50 / TM 0 N
     * Extent: UK - offshore - North Sea.
     */
    public const EPSG_ED50_TM_0_N = 'urn:ogc:def:crs:EPSG::23090';

    /**
     * ED50 / TM 5 NE
     * Extent: Netherlands - offshore North Sea.
     */
    public const EPSG_ED50_TM_5_NE = 'urn:ogc:def:crs:EPSG::23095';

    /**
     * ED50 / TM 6 NE
     * Extent: France - offshore Mediterranean
     * Used by Total.
     */
    public const EPSG_ED50_TM_6_NE = 'urn:ogc:def:crs:EPSG::5627';

    /**
     * ED50 / UTM zone 28N
     * Extent: Europe - between 18°W and 12°W - Ireland offshore.
     */
    public const EPSG_ED50_UTM_ZONE_28N = 'urn:ogc:def:crs:EPSG::23028';

    /**
     * ED50 / UTM zone 29N
     * Extent: Europe - between 12°W and 6°W - Faroe Islands - onshore; Spain - mainland onshore; Ireland offshore.
     */
    public const EPSG_ED50_UTM_ZONE_29N = 'urn:ogc:def:crs:EPSG::23029';

    /**
     * ED50 / UTM zone 30N
     * Extent: Europe - between 6°W and 0°W - Channel Islands (Jersey, Guernsey); France offshore; Gibraltar; Ireland
     * offshore; Norway including Svalbard - offshore; Spain - onshore; United Kingdom - UKCS offshore.
     */
    public const EPSG_ED50_UTM_ZONE_30N = 'urn:ogc:def:crs:EPSG::23030';

    /**
     * ED50 / UTM zone 31N
     * Extent: Europe - between 0°E and 6°E - Andorra; Denmark (North Sea); France - offshore; Germany - offshore;
     * Netherlands - offshore; Norway including Svalbard; Spain - onshore (mainland and Balearic Islands); United
     * Kingdom - offshore UKCS.
     */
    public const EPSG_ED50_UTM_ZONE_31N = 'urn:ogc:def:crs:EPSG::23031';

    /**
     * ED50 / UTM zone 32N
     * Extent: Europe - between 6°E and 12°E - Denmark; France - offshore; Germany offshore; Italy; Netherlands
     * offshore; Norway including Svalbard.
     */
    public const EPSG_ED50_UTM_ZONE_32N = 'urn:ogc:def:crs:EPSG::23032';

    /**
     * ED50 / UTM zone 33N
     * Extent: Europe - between 12°E and 18°E - Denmark (including Bornholm); Italy including San Marino and Vatican
     * City State; Malta; Norway including Svalbard.
     */
    public const EPSG_ED50_UTM_ZONE_33N = 'urn:ogc:def:crs:EPSG::23033';

    /**
     * ED50 / UTM zone 34N
     * Extent: Europe - between 18°E and 24°E - Greece - offshore; Italy; Norway including Svalbard.
     */
    public const EPSG_ED50_UTM_ZONE_34N = 'urn:ogc:def:crs:EPSG::23034';

    /**
     * ED50 / UTM zone 35N
     * Extent: Europe - between 24°E and 30°E - Greece - offshore; Norway including Svalbard; Turkey. Egypt - Western
     * Desert.
     */
    public const EPSG_ED50_UTM_ZONE_35N = 'urn:ogc:def:crs:EPSG::23035';

    /**
     * ED50 / UTM zone 36N
     * Extent: Europe - between 30°E and 36°E - Israel - offshore; Jordan; Norway including Svalbard; Turkey.
     */
    public const EPSG_ED50_UTM_ZONE_36N = 'urn:ogc:def:crs:EPSG::23036';

    /**
     * ED50 / UTM zone 37N
     * Extent: Europe - between 36°E and 42°E - Jordan; Norway including Svalbard - offshore; Turkey.
     */
    public const EPSG_ED50_UTM_ZONE_37N = 'urn:ogc:def:crs:EPSG::23037';

    /**
     * ED50 / UTM zone 38N
     * Extent: Europe - between 42°E and 48°E - Turkey.
     */
    public const EPSG_ED50_UTM_ZONE_38N = 'urn:ogc:def:crs:EPSG::23038';

    /**
     * Egypt 1907 / Blue Belt
     * Extent: Egypt - east of 33°E - onshore plus offshore Gulf of Suez
     * Also known as Egypt 1907 / Green Belt. Oil industry usually uses Egypt 1907 / Red Belt rather than this
     * projected CRS.
     */
    public const EPSG_EGYPT_1907_BLUE_BELT = 'urn:ogc:def:crs:EPSG::22991';

    /**
     * Egypt 1907 / Extended Purple Belt
     * Extent: Egypt - west of 29°E; south of approximately 28°11'N.
     */
    public const EPSG_EGYPT_1907_EXTENDED_PURPLE_BELT = 'urn:ogc:def:crs:EPSG::22994';

    /**
     * Egypt 1907 / Purple Belt
     * Extent: Egypt - onshore west of 29°E and north of approximately 28°11'N.
     */
    public const EPSG_EGYPT_1907_PURPLE_BELT = 'urn:ogc:def:crs:EPSG::22993';

    /**
     * Egypt 1907 / Red Belt
     * Extent: Egypt - onshore between 29°E and 33°E, offshore Mediterranean east of 29°E and offshore Gulf of Suez
     * See also Egypt 1907 / Blue Belt for non oil industry usage in Sinai peninsula.
     */
    public const EPSG_EGYPT_1907_RED_BELT = 'urn:ogc:def:crs:EPSG::22992';

    /**
     * Egypt Gulf of Suez S-650 TL / Red Belt
     * Extent: Egypt - Gulf of Suez
     * Differs from Egypt 1907 / Red Belt (CRS code 22992) by approximately 20m.
     */
    public const EPSG_EGYPT_GULF_OF_SUEZ_S_650_TL_RED_BELT = 'urn:ogc:def:crs:EPSG::3355';

    /**
     * ELD79 / Libya zone 10
     * Extent: Libya - onshore between 18°E and 20°E.
     */
    public const EPSG_ELD79_LIBYA_ZONE_10 = 'urn:ogc:def:crs:EPSG::2073';

    /**
     * ELD79 / Libya zone 11
     * Extent: Libya - onshore between 20°E and 22°E.
     */
    public const EPSG_ELD79_LIBYA_ZONE_11 = 'urn:ogc:def:crs:EPSG::2074';

    /**
     * ELD79 / Libya zone 12
     * Extent: Libya - onshore between 22°E and 24°E.
     */
    public const EPSG_ELD79_LIBYA_ZONE_12 = 'urn:ogc:def:crs:EPSG::2075';

    /**
     * ELD79 / Libya zone 13
     * Extent: Libya - onshore east of 24°E.
     */
    public const EPSG_ELD79_LIBYA_ZONE_13 = 'urn:ogc:def:crs:EPSG::2076';

    /**
     * ELD79 / Libya zone 5
     * Extent: Libya - west of 10°E.
     */
    public const EPSG_ELD79_LIBYA_ZONE_5 = 'urn:ogc:def:crs:EPSG::2068';

    /**
     * ELD79 / Libya zone 6
     * Extent: Libya - onshore between 10°E and 12°E.
     */
    public const EPSG_ELD79_LIBYA_ZONE_6 = 'urn:ogc:def:crs:EPSG::2069';

    /**
     * ELD79 / Libya zone 7
     * Extent: Libya - onshore between 12°E and 14°E.
     */
    public const EPSG_ELD79_LIBYA_ZONE_7 = 'urn:ogc:def:crs:EPSG::2070';

    /**
     * ELD79 / Libya zone 8
     * Extent: Libya - onshore between 14°E and 16°E.
     */
    public const EPSG_ELD79_LIBYA_ZONE_8 = 'urn:ogc:def:crs:EPSG::2071';

    /**
     * ELD79 / Libya zone 9
     * Extent: Libya - onshore between 16°E and 18°E.
     */
    public const EPSG_ELD79_LIBYA_ZONE_9 = 'urn:ogc:def:crs:EPSG::2072';

    /**
     * ELD79 / TM 12 NE
     * Extent: Libya - onshore west of 15°E.
     */
    public const EPSG_ELD79_TM_12_NE = 'urn:ogc:def:crs:EPSG::2087';

    /**
     * ELD79 / UTM zone 32N
     * Extent: Libya - onshore west of 12°E.
     */
    public const EPSG_ELD79_UTM_ZONE_32N = 'urn:ogc:def:crs:EPSG::2077';

    /**
     * ELD79 / UTM zone 33N
     * Extent: Libya - onshore between 12°E and 18°E.
     */
    public const EPSG_ELD79_UTM_ZONE_33N = 'urn:ogc:def:crs:EPSG::2078';

    /**
     * ELD79 / UTM zone 34N
     * Extent: Libya - onshore between 18°E and 24°E.
     */
    public const EPSG_ELD79_UTM_ZONE_34N = 'urn:ogc:def:crs:EPSG::2079';

    /**
     * ELD79 / UTM zone 35N
     * Extent: Libya - onshore east of 24°E.
     */
    public const EPSG_ELD79_UTM_ZONE_35N = 'urn:ogc:def:crs:EPSG::2080';

    /**
     * EOS21 Grid
     * Extent: UK - on or related to the complex of rail routes in the East of Scotland, incorporating the route from
     * Tweedbank through the Borders to Edinburgh; the line from Edinburgh to Aberdeen; routes via Kirkaldy and
     * Cowdenbeath; and routes via Leuchars and Perth to Dundee
     * The CRS's definition through transformation ETRS89-GBR [OSNet v2009] to EOS21-IRF (1) (code 9740) and map
     * projection EOS21-TM (code 9738) emulates the EOS21 Snake projection applied to ETRS89 as realized through OSNet
     * v2009.
     */
    public const EPSG_EOS21_GRID = 'urn:ogc:def:crs:EPSG::9741';

    /**
     * Estonian Coordinate System of 1992
     * Extent: Estonia - onshore
     * EST97 / TM Baltic (CRS code 25884) used for medium and small scale applications. Replaced by Estonian Coordinate
     * System of 1997 (code 3301).
     */
    public const EPSG_ESTONIAN_COORDINATE_SYSTEM_OF_1992 = 'urn:ogc:def:crs:EPSG::3300';

    /**
     * Estonian Coordinate System of 1997
     * Extent: Estonia
     * Replaces Estonian Coordinate System of 1992 (code 3300). EST97 / TM Baltic (CRS code 25884) used for medium and
     * small scale applications.
     */
    public const EPSG_ESTONIAN_COORDINATE_SYSTEM_OF_1997 = 'urn:ogc:def:crs:EPSG::3301';

    /**
     * @deprecated use EPSG_ETRS89_POL_PL_ETRF2000_CS2000_15 instead
     */
    public const EPSG_ETRF2000_PL_CS2000_15 = 'urn:ogc:def:crs:EPSG::2176';

    /**
     * @deprecated use EPSG_ETRS89_POL_PL_ETRF2000_CS2000_18 instead
     */
    public const EPSG_ETRF2000_PL_CS2000_18 = 'urn:ogc:def:crs:EPSG::2177';

    /**
     * @deprecated use EPSG_ETRS89_POL_PL_ETRF2000_CS2000_21 instead
     */
    public const EPSG_ETRF2000_PL_CS2000_21 = 'urn:ogc:def:crs:EPSG::2178';

    /**
     * @deprecated use EPSG_ETRS89_POL_PL_ETRF2000_CS2000_24 instead
     */
    public const EPSG_ETRF2000_PL_CS2000_24 = 'urn:ogc:def:crs:EPSG::2179';

    /**
     * @deprecated use EPSG_ETRS89_PL_1992 instead
     */
    public const EPSG_ETRF2000_PL_CS92 = 'urn:ogc:def:crs:EPSG::2180';

    /**
     * @deprecated use EPSG_ETRS89_ALB_2008_ALBANIA_LCC_2010 instead
     */
    public const EPSG_ETRS89_ALBANIA_LCC_2010 = 'urn:ogc:def:crs:EPSG::6962';

    /**
     * @deprecated use EPSG_ETRS89_ALB_2008_ALBANIA_TM_2010 instead
     */
    public const EPSG_ETRS89_ALBANIA_TM_2010 = 'urn:ogc:def:crs:EPSG::6870';

    /**
     * ETRS89-ALB [2008] / Albania LCC 2010
     * Extent: Albania - onshore
     * ETRS89-ALB [2008] / Albania TM 2010 (CRS code 6870) used for larger scales.
     */
    public const EPSG_ETRS89_ALB_2008_ALBANIA_LCC_2010 = 'urn:ogc:def:crs:EPSG::6962';

    /**
     * ETRS89-ALB [2008] / Albania TM 2010
     * Extent: Albania - onshore
     * Planimetric component of Albanian Geodetic Reference Framework (KRGJSH). ETRS89-ALB [2008] / Albania LCC 2010
     * (CRS code 6962) used for mapping at scales of 1/500,000 and smaller.
     */
    public const EPSG_ETRS89_ALB_2008_ALBANIA_TM_2010 = 'urn:ogc:def:crs:EPSG::6870';

    /**
     * @deprecated use EPSG_ETRS89_AUT_2002_AUSTRIA_LAMBERT instead
     */
    public const EPSG_ETRS89_AUSTRIA_LAMBERT = 'urn:ogc:def:crs:EPSG::3416';

    /**
     * ETRS89-AUT [2002] / Austria Lambert
     * Extent: Austria
     * Replaces MGI / Austria Lambert (CRS code 31287).
     */
    public const EPSG_ETRS89_AUT_2002_AUSTRIA_LAMBERT = 'urn:ogc:def:crs:EPSG::3416';

    /**
     * @deprecated use EPSG_ETRS89_BEL_BEREF2002_BELGIAN_LAMBERT_2005 instead
     */
    public const EPSG_ETRS89_BELGIAN_LAMBERT_2005 = 'urn:ogc:def:crs:EPSG::3447';

    /**
     * @deprecated use EPSG_ETRS89_BEL_BEREF2002_BELGIAN_LAMBERT_2008 instead
     */
    public const EPSG_ETRS89_BELGIAN_LAMBERT_2008 = 'urn:ogc:def:crs:EPSG::3812';

    /**
     * ETRS89-BEL [BEREF2002] / Belgian Lambert 2005
     * Extent: Belgium - onshore
     * Coordinates referenced to ETRS89-BEL [BEREF2002] / Lambert 2005 differ from coordinates referenced to BD72 /
     * Lambert 1972 (CRS code 31370) by approximately 1km in easting and northing. Replaced in 2008 by ETRS89-BEL
     * [BEREF2002] / Lambert 2008 (CRS code 3812).
     */
    public const EPSG_ETRS89_BEL_BEREF2002_BELGIAN_LAMBERT_2005 = 'urn:ogc:def:crs:EPSG::3447';

    /**
     * ETRS89-BEL [BEREF2002] / Belgian Lambert 2008
     * Extent: Belgium - onshore
     * Replaces ETRS89-BEL [BEREF2002] / Lambert 2005 (CRS code 3447). Coordinates referenced to ETRS89-BEL [BEREF2002]
     * / Lambert 2008 differ from coordinates referenced to BD72 / Lambert 1972 (CRS code 31370) by approximately 500km
     * in easting and northing. Replaced by ETRS89-BEL [BEREF2011] / Lambert 2008 (CRS code 11219).
     */
    public const EPSG_ETRS89_BEL_BEREF2002_BELGIAN_LAMBERT_2008 = 'urn:ogc:def:crs:EPSG::3812';

    /**
     * ETRS89-BEL [BEREF2011] / Belgian Lambert 2008
     * Extent: Belgium - onshore
     * Replaces ETRS89-BEL [BEREF2002] / Lambert 2008 (CRS code 3812).
     */
    public const EPSG_ETRS89_BEL_BEREF2011_BELGIAN_LAMBERT_2008 = 'urn:ogc:def:crs:EPSG::11219';

    /**
     * ETRS89-BGR [BGS2005] / CCS2005
     * Extent: Bulgaria - onshore
     * Adopted 2010-07-29. See ETRS89-BGR [BGS2005] / UTM zone 34N (N-E) and ETRS89-BGR [BGS2005] / UTM zone 35N (N-E)
     * (CRS codes 7799 and 7800) for smaller scale mapping purposes.
     */
    public const EPSG_ETRS89_BGR_BGS2005_CCS2005 = 'urn:ogc:def:crs:EPSG::7801';

    /**
     * ETRS89-BGR [BGS2005] / UTM zone 34N
     * Extent: Bulgaria - west of 24°E
     * See ETRS89-BGR [BGS2005] / UTM zone 34N (N-E) (CRS code 7799) for similar CRS with north-east axis order defined
     * as the official system in Bulgaria.
     */
    public const EPSG_ETRS89_BGR_BGS2005_UTM_ZONE_34N = 'urn:ogc:def:crs:EPSG::7803';

    /**
     * ETRS89-BGR [BGS2005] / UTM zone 34N (N-E)
     * Extent: Bulgaria - west of 24°E
     * Adopted 2010-07-29, replacing earlier systems. See ETRS89-BGR [BGS2005] / CCS2005 (CRS code 7801) for cadastral
     * and other large scale mapping purposes. See BGS2005 / UTM zone 34N (CRS code 7803) for similar CRS with
     * east-north axis order used for GIS purposes.
     */
    public const EPSG_ETRS89_BGR_BGS2005_UTM_ZONE_34N_N_E = 'urn:ogc:def:crs:EPSG::7799';

    /**
     * ETRS89-BGR [BGS2005] / UTM zone 35N
     * Extent: Bulgaria - onshore east of 24°E, offshore west of 30°E
     * See ETRS89-BGR [BGS2005] / UTM zone 35N (N-E) (CRS code 7800) for similar CRS with north-east axis order defined
     * as the official system in Bulgaria.
     */
    public const EPSG_ETRS89_BGR_BGS2005_UTM_ZONE_35N = 'urn:ogc:def:crs:EPSG::9391';

    /**
     * ETRS89-BGR [BGS2005] / UTM zone 35N (N-E)
     * Extent: Bulgaria - onshore east of 24°E, offshore west of 30°E
     * Adopted 2010-07-29, replacing earlier systems. See ETRS89-BGR [BGS2005] / CCS2005 (CRS code 7801) for cadastral
     * and other large scale mapping purposes. See BGS2005 / UTM zone 35N (CRS code 9391) for similar CRS with
     * east-north axis order used for GIS purposes.
     */
    public const EPSG_ETRS89_BGR_BGS2005_UTM_ZONE_35N_N_E = 'urn:ogc:def:crs:EPSG::7800';

    /**
     * ETRS89-BGR [BGS2005] / UTM zone 36N
     * Extent: Bulgaria - offshore east of 30°E.
     */
    public const EPSG_ETRS89_BGR_BGS2005_UTM_ZONE_36N = 'urn:ogc:def:crs:EPSG::7805';

    /**
     * ETRS89-BIH [BH_ETRS89] / TM
     * Extent: Bosnia and Herzegovina
     * Replaces MGI / Balkans zones 5-7 (CRS codes 8677, 8678 and 6316) in Bosnia and Herzegovina.
     */
    public const EPSG_ETRS89_BIH_BH_ETRS89_TM = 'urn:ogc:def:crs:EPSG::10329';

    /**
     * ETRS89-DEU [ETRS89/DREF91/2016] / 3-degree Gauss-Kruger zone 3
     * Extent: Germany - Hamburg, including Neuwerk, Nigehörn, Scharhörn and surrounding maritime area
     * Replaces CRS code 8395 from 2016-12-01.
     */
    public const EPSG_ETRS89_DEU_ETRS89_DREF91_2016_3_DEGREE_GAUSS_KRUGER_ZONE_3 = 'urn:ogc:def:crs:EPSG::10285';

    /**
     * ETRS89-DEU [ETRS89/DREF91/2016] / UTM zone 31N
     * Extent: Germany west of 6°E
     * Replaces ETRS89 / UTM zone 31N (CRS code 25831) for cadastre and engineering survey in Germany.
     */
    public const EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_31N = 'urn:ogc:def:crs:EPSG::10731';

    /**
     * ETRS89-DEU [ETRS89/DREF91/2016] / UTM zone 31N (N-zE)
     * Extent: Germany west of 6°E
     * Variant of ETRS89/DREF91/2016 / UTM zone 31N (CRS code 10731) in which axis order is N,E and easting has zone
     * prefix. Replaces ETRS89 / UTM zone 31N (N-zE) (code 5651) for cadastre and engineering survey.
     */
    public const EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_31N_N_ZE = 'urn:ogc:def:crs:EPSG::10286';

    /**
     * ETRS89-DEU [ETRS89/DREF91/2016] / UTM zone 31N (zE-N)
     * Extent: Germany west of 6°E
     * Variant of ETRS89/DREF91/2016 / UTM zone 31N (CRS code 10731) in which axis order is E,N and easting has zone
     * prefix. Replaces ETRS89 / UTM zone 31N (zE-N) (code 5649) for cadastre and engineering survey.
     */
    public const EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_31N_ZE_N = 'urn:ogc:def:crs:EPSG::10287';

    /**
     * ETRS89-DEU [ETRS89/DREF91/2016] / UTM zone 32N
     * Extent: Germany between 6°E and 12°E - Baden-Wurtemberg, Bayern, Bremen, Hamburg, Hessen,
     * Mecklenburg-Vorpommern, Niedersachsen, Nordrhein-Westfalen, Rheinland-Pfalz, Saarland, Sachsen, Sachsen-Anhalt,
     * Schleswig-Holstein, Thuringen
     * Replaces ETRS89 / UTM zone 32N (CRS code 25832) for cadastre and engineering survey in Germany. For Brandenburg
     * west of 12°E use CRS code 10733.
     */
    public const EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_32N = 'urn:ogc:def:crs:EPSG::10732';

    /**
     * ETRS89-DEU [ETRS89/DREF91/2016] / UTM zone 32N (N-zE)
     * Extent: Germany between 6°E and 12°E - Baden-Wurtemberg, Bayern, Bremen, Hamburg, Hessen,
     * Mecklenburg-Vorpommern, Niedersachsen, Nordrhein-Westfalen, Rheinland-Pfalz, Saarland, Sachsen, Sachsen-Anhalt,
     * Schleswig-Holstein, Thuringen
     * Variant of ETRS89/DREF91/2016 / UTM zone 32N (CRS code 10732) in which axis order is N,E and easting has zone
     * prefix. Replaces ETRS89 / UTM zone 32N (N-zE) (code 5652) for cadastre and engineering survey.  For Brandenburg
     * west of 12°E use CRS code 10290.
     */
    public const EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_32N_N_ZE = 'urn:ogc:def:crs:EPSG::10288';

    /**
     * ETRS89-DEU [ETRS89/DREF91/2016] / UTM zone 32N (zE-N)
     * Extent: Germany between 6°E and 12°E - Baden-Wurtemberg, Bayern, Bremen, Hamburg, Hessen,
     * Mecklenburg-Vorpommern, Niedersachsen, Nordrhein-Westfalen, Rheinland-Pfalz, Saarland, Sachsen, Sachsen-Anhalt,
     * Schleswig-Holstein, Thuringen
     * Variant of ETRS89/DREF91/2016 / UTM zone 32N (CRS code 10732) in which axis order is E,N and easting has zone
     * prefix. Replaces ETRS89 / UTM zone 32N (zE-N) (code 4647) for cadastre and engineering survey. For Brandenburg
     * west of 12°E use CRS code 10291.
     */
    public const EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_32N_ZE_N = 'urn:ogc:def:crs:EPSG::10289';

    /**
     * ETRS89-DEU [ETRS89/DREF91/2016] / UTM zone 33N
     * Extent: Germany east of 12°E, together with that part of Brandenburg state west of 12°E - Bayern, Berlin,
     * Brandenburg (all state), Mecklenburg-Vorpommern, Sachsen, Sachsen-Anhalt, Thuringen
     * Replaces ETRS89 / UTM zone 33N (CRS code 25833) for cadastre and engineering survey in Germany.
     */
    public const EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_33N = 'urn:ogc:def:crs:EPSG::10733';

    /**
     * ETRS89-DEU [ETRS89/DREF91/2016] / UTM zone 33N (N-zE)
     * Extent: Germany east of 12°E, together with that part of Brandenburg state west of 12°E - Bayern, Berlin,
     * Brandenburg (all state), Mecklenburg-Vorpommern, Sachsen, Sachsen-Anhalt, Thuringen
     * Variant of ETRS89/DREF91/2016 / UTM zone 33N (CRS code 10733) in which axis order is N,E and easting has zone
     * prefix. Replaces ETRS89 / UTM zone 33N (N-zE) (code 5653) for cadastre and engineering survey.
     */
    public const EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_33N_N_ZE = 'urn:ogc:def:crs:EPSG::10290';

    /**
     * ETRS89-DEU [ETRS89/DREF91/2016] / UTM zone 33N (zE-N)
     * Extent: Germany east of 12°E, together with that part of Brandenburg state west of 12°E - Bayern, Berlin,
     * Brandenburg (all state), Mecklenburg-Vorpommern, Sachsen, Sachsen-Anhalt, Thuringen
     * Variant of ETRS89/DREF91/2016 / UTM zone 33N (CRS code 10733) in which axis order is E,N and easting has zone
     * prefix. Replaces ETRS89 / UTM zone 33N (zE-N) (code 5650) for cadastre and engineering survey.
     */
    public const EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_33N_ZE_N = 'urn:ogc:def:crs:EPSG::10291';

    /**
     * ETRS89 / DKTM1
     * Extent: Denmark - Jutland onshore west of 10°E
     * For large scale topographic mapping and cadastral survey ETRS89 / Kp2000 Jutland (CRS code 2196) is used. For
     * medium and small scale topographic mapping ETRS89 / UTM zone 32N (CRS code 25832) is used.
     */
    public const EPSG_ETRS89_DKTM1 = 'urn:ogc:def:crs:EPSG::4093';

    /**
     * ETRS89 / DKTM2
     * Extent: Denmark - onshore - Jutland east of 9°E and Funen
     * For large scale topographic mapping and cadastral survey ETRS89 / Kp2000 Jutland (CRS code 2196) is used. For
     * medium and small scale topographic mapping ETRS89 / UTM zone 32N (CRS code 25832) is used.
     */
    public const EPSG_ETRS89_DKTM2 = 'urn:ogc:def:crs:EPSG::4094';

    /**
     * ETRS89 / DKTM3
     * Extent: Denmark - Zealand and Lolland (onshore)
     * For large scale topographic mapping and cadastral survey ETRS89 / Kp2000 Zealand (CRS code 2197) is used. For
     * medium and small scale topographic mapping ETRS89 / UTM (CRS codes 25832 and 25833) are used.
     */
    public const EPSG_ETRS89_DKTM3 = 'urn:ogc:def:crs:EPSG::4095';

    /**
     * ETRS89 / DKTM4
     * Extent: Denmark - Bornholm onshore
     * For large scale topographic mapping and cadastral survey ETRS89 / Kp2000 Bornholm (CRS code 2198) is used. For
     * medium and small scale topographic mapping ETRS89 / UTM zone 33N (CRS code 25833) is used.
     */
    public const EPSG_ETRS89_DKTM4 = 'urn:ogc:def:crs:EPSG::4096';

    /**
     * @deprecated use EPSG_ETRS89_DEU_ETRS89_DREF91_2016_3_DEGREE_GAUSS_KRUGER_ZONE_3 instead
     */
    public const EPSG_ETRS89_DREF91_2016_3_DEGREE_GAUSS_KRUGER_ZONE_3 = 'urn:ogc:def:crs:EPSG::10285';

    /**
     * @deprecated use EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_31N instead
     */
    public const EPSG_ETRS89_DREF91_2016_UTM_ZONE_31N = 'urn:ogc:def:crs:EPSG::10731';

    /**
     * @deprecated use EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_31N_N_ZE instead
     */
    public const EPSG_ETRS89_DREF91_2016_UTM_ZONE_31N_N_ZE = 'urn:ogc:def:crs:EPSG::10286';

    /**
     * @deprecated use EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_31N_ZE_N instead
     */
    public const EPSG_ETRS89_DREF91_2016_UTM_ZONE_31N_ZE_N = 'urn:ogc:def:crs:EPSG::10287';

    /**
     * @deprecated use EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_32N instead
     */
    public const EPSG_ETRS89_DREF91_2016_UTM_ZONE_32N = 'urn:ogc:def:crs:EPSG::10732';

    /**
     * @deprecated use EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_32N_N_ZE instead
     */
    public const EPSG_ETRS89_DREF91_2016_UTM_ZONE_32N_N_ZE = 'urn:ogc:def:crs:EPSG::10288';

    /**
     * @deprecated use EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_32N_ZE_N instead
     */
    public const EPSG_ETRS89_DREF91_2016_UTM_ZONE_32N_ZE_N = 'urn:ogc:def:crs:EPSG::10289';

    /**
     * @deprecated use EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_33N instead
     */
    public const EPSG_ETRS89_DREF91_2016_UTM_ZONE_33N = 'urn:ogc:def:crs:EPSG::10733';

    /**
     * @deprecated use EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_33N_N_ZE instead
     */
    public const EPSG_ETRS89_DREF91_2016_UTM_ZONE_33N_N_ZE = 'urn:ogc:def:crs:EPSG::10290';

    /**
     * @deprecated use EPSG_ETRS89_DEU_ETRS89_DREF91_2016_UTM_ZONE_33N_ZE_N instead
     */
    public const EPSG_ETRS89_DREF91_2016_UTM_ZONE_33N_ZE_N = 'urn:ogc:def:crs:EPSG::10291';

    /**
     * ETRS89 / EPSG Arctic zone 2-22
     * Extent: Arctic - between 84°30'N and 79°30'N, approximately 4°W to approximately 36°E.
     */
    public const EPSG_ETRS89_EPSG_ARCTIC_ZONE_2_22 = 'urn:ogc:def:crs:EPSG::6069';

    /**
     * ETRS89 / EPSG Arctic zone 3-11
     * Extent: Arctic (Norway (Svalbard)) - between 81°10'N and 76°10'N.
     */
    public const EPSG_ETRS89_EPSG_ARCTIC_ZONE_3_11 = 'urn:ogc:def:crs:EPSG::6070';

    /**
     * ETRS89 / EPSG Arctic zone 4-26
     * Extent: Arctic - between 77°50'N and 72°50'N, approximately 2°W to approximately 22°E. May be extended
     * westwards or eastwards within the latitude limits.
     */
    public const EPSG_ETRS89_EPSG_ARCTIC_ZONE_4_26 = 'urn:ogc:def:crs:EPSG::6071';

    /**
     * ETRS89 / EPSG Arctic zone 4-28
     * Extent: Arctic - between 77°50'N and 72°50'N, approximately 22°E to approximately 46°E. May be extended
     * westwards or eastwards within the latitude limits.
     */
    public const EPSG_ETRS89_EPSG_ARCTIC_ZONE_4_28 = 'urn:ogc:def:crs:EPSG::6072';

    /**
     * ETRS89 / EPSG Arctic zone 5-11
     * Extent: Arctic - between 74°30'N and 69°30'N, approximately 4°E to approximately 24°E. May be extended
     * westwards or eastwards within the latitude limits.
     */
    public const EPSG_ETRS89_EPSG_ARCTIC_ZONE_5_11 = 'urn:ogc:def:crs:EPSG::6073';

    /**
     * ETRS89 / EPSG Arctic zone 5-13
     * Extent: Arctic - between 74°30'N and 69°30'N, approximately 24°E to approximately 44°E. May be extended
     * westwards or eastwards within the latitude limits.
     */
    public const EPSG_ETRS89_EPSG_ARCTIC_ZONE_5_13 = 'urn:ogc:def:crs:EPSG::6074';

    /**
     * ETRS89 / EPSG Arctic zone 5-47
     * Extent: Arctic - between 74°30'N and 69°30'N, approximately 15°W to approximately 5°E. May be extended
     * westwards or eastwards within the latitude limits.
     */
    public const EPSG_ETRS89_EPSG_ARCTIC_ZONE_5_47 = 'urn:ogc:def:crs:EPSG::6125';

    /**
     * ETRS89-ESP [REGENTE] / UTM zone 28N
     * Extent: Spain - mainland offshore west of 12°W
     * See ETRS89-ESP [REGENTE] / UTM zone 28N (N-E) (CRS code 11142) for alternative CRS with north-east axis order.
     */
    public const EPSG_ETRS89_ESP_REGENTE_UTM_ZONE_28N = 'urn:ogc:def:crs:EPSG::11141';

    /**
     * ETRS89-ESP [REGENTE] / UTM zone 28N (N-E)
     * Extent: Spain - mainland offshore west of 12°W
     * See ETRS89-ESP [REGENTE] / UTM zone 28N (CRS code 11141) for CRS with preferred east-north axis order.
     */
    public const EPSG_ETRS89_ESP_REGENTE_UTM_ZONE_28N_N_E = 'urn:ogc:def:crs:EPSG::11142';

    /**
     * ETRS89-ESP [REGENTE] / UTM zone 29N
     * Extent: Spain - mainland between 12°W and 6°W
     * See ETRS89-ESP [REGENTE] / UTM zone 29N (N-E) (CRS code 11144) for alternative CRS with north-east axis order.
     */
    public const EPSG_ETRS89_ESP_REGENTE_UTM_ZONE_29N = 'urn:ogc:def:crs:EPSG::11143';

    /**
     * ETRS89-ESP [REGENTE] / UTM zone 29N (N-E)
     * Extent: Spain - mainland between 12°W and 6°W
     * See ETRS89-ESP [REGENTE] / UTM zone 29N (CRS code 11143) for CRS with preferred east-north axis order.
     */
    public const EPSG_ETRS89_ESP_REGENTE_UTM_ZONE_29N_N_E = 'urn:ogc:def:crs:EPSG::11144';

    /**
     * ETRS89-ESP [REGENTE] / UTM zone 30N
     * Extent: Spain - mainland between 6°W and 0°E, including Ceuta and Melilla
     * See ETRS89-ESP [REGENTE] / UTM zone 30N (N-E) (CRS code 11146) for alternative CRS with north-east axis order.
     */
    public const EPSG_ETRS89_ESP_REGENTE_UTM_ZONE_30N = 'urn:ogc:def:crs:EPSG::11145';

    /**
     * ETRS89-ESP [REGENTE] / UTM zone 30N (N-E)
     * Extent: Spain - mainland between 6°W and 0°E, including Ceuta and Melilla
     * See ETRS89-ESP [REGENTE] / UTM zone 30N (CRS code 11145) for CRS with preferred east-north axis order.
     */
    public const EPSG_ETRS89_ESP_REGENTE_UTM_ZONE_30N_N_E = 'urn:ogc:def:crs:EPSG::11146';

    /**
     * ETRS89-ESP [REGENTE] / UTM zone 31N
     * Extent: Spain - east of 0°E, including the Balearic Islands
     * See ETRS89-ESP [REGENTE] / UTM zone 31N (N-E) (CRS code 11148) for alternative CRS with north-east axis order.
     */
    public const EPSG_ETRS89_ESP_REGENTE_UTM_ZONE_31N = 'urn:ogc:def:crs:EPSG::11147';

    /**
     * ETRS89-ESP [REGENTE] / UTM zone 31N (N-E)
     * Extent: Spain - east of 0°E, including the Balearic Islands
     * See ETRS89-ESP [REGENTE] / UTM zone 31N (CRS code 11147) for CRS with preferred east-north axis order.
     */
    public const EPSG_ETRS89_ESP_REGENTE_UTM_ZONE_31N_N_E = 'urn:ogc:def:crs:EPSG::11148';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK19FIN instead
     */
    public const EPSG_ETRS89_ETRS_GK19FIN = 'urn:ogc:def:crs:EPSG::3126';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK20FIN instead
     */
    public const EPSG_ETRS89_ETRS_GK20FIN = 'urn:ogc:def:crs:EPSG::3127';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK21FIN instead
     */
    public const EPSG_ETRS89_ETRS_GK21FIN = 'urn:ogc:def:crs:EPSG::3128';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK22FIN instead
     */
    public const EPSG_ETRS89_ETRS_GK22FIN = 'urn:ogc:def:crs:EPSG::3129';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK23FIN instead
     */
    public const EPSG_ETRS89_ETRS_GK23FIN = 'urn:ogc:def:crs:EPSG::3130';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK24FIN instead
     */
    public const EPSG_ETRS89_ETRS_GK24FIN = 'urn:ogc:def:crs:EPSG::3131';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK25FIN instead
     */
    public const EPSG_ETRS89_ETRS_GK25FIN = 'urn:ogc:def:crs:EPSG::3132';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK26FIN instead
     */
    public const EPSG_ETRS89_ETRS_GK26FIN = 'urn:ogc:def:crs:EPSG::3133';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK27FIN instead
     */
    public const EPSG_ETRS89_ETRS_GK27FIN = 'urn:ogc:def:crs:EPSG::3134';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK28FIN instead
     */
    public const EPSG_ETRS89_ETRS_GK28FIN = 'urn:ogc:def:crs:EPSG::3135';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK29FIN instead
     */
    public const EPSG_ETRS89_ETRS_GK29FIN = 'urn:ogc:def:crs:EPSG::3136';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK30FIN instead
     */
    public const EPSG_ETRS89_ETRS_GK30FIN = 'urn:ogc:def:crs:EPSG::3137';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK31FIN instead
     */
    public const EPSG_ETRS89_ETRS_GK31FIN = 'urn:ogc:def:crs:EPSG::3138';

    /**
     * ETRS89-extended / LAEA Europe
     * Extent: Europe - European Union (EU) countries and candidates. Europe: Albania; Andorra; Austria; Belgium;
     * Bosnia and Herzegovina; Bulgaria; Croatia; Cyprus; Czechia; Denmark; Estonia; Faroe Islands; Finland; France;
     * Germany; Gibraltar; Greece; Hungary; Iceland; Ireland; Italy; Kosovo; Latvia; Liechtenstein; Lithuania;
     * Luxembourg; Malta; Monaco; Montenegro; Netherlands; North Macedonia; Norway including Svalbard and Jan Mayen;
     * Poland; Portugal including Madeira and Azores; Romania; San Marino; Serbia; Slovakia; Slovenia; Spain including
     * Canary Islands; Sweden; Switzerland; Turkey; UK including Channel Islands and Isle of Man; Vatican City State
     * Use ETRS89 / LCC for conformal mapping at 1:500,000 scale or smaller or ETRS89 / UTM for conformal mapping at
     * scales larger than 1:500,000. Use formally limited to ETRS89 area of continental Europe but extended for
     * pan-European analysis at small scales.
     */
    public const EPSG_ETRS89_EXTENDED_LAEA_EUROPE = 'urn:ogc:def:crs:EPSG::3035';

    /**
     * ETRS89-extended / LCC Europe
     * Extent: Europe - European Union (EU) countries and candidates. Europe: Albania; Andorra; Austria; Belgium;
     * Bosnia and Herzegovina; Bulgaria; Croatia; Cyprus; Czechia; Denmark; Estonia; Faroe Islands; Finland; France;
     * Germany; Gibraltar; Greece; Hungary; Iceland; Ireland; Italy; Kosovo; Latvia; Liechtenstein; Lithuania;
     * Luxembourg; Malta; Monaco; Montenegro; Netherlands; North Macedonia; Norway including Svalbard and Jan Mayen;
     * Poland; Portugal including Madeira and Azores; Romania; San Marino; Serbia; Slovakia; Slovenia; Spain including
     * Canary Islands; Sweden; Switzerland; Turkey; UK including Channel Islands and Isle of Man; Vatican City State
     * Use formally limited to ETRS89 area of continental Europe but extended for pan-European analysis at small
     * scales. ETRS89 / UTM used for conformal mapping at scales larger than 1:500,000. ETRS89 / LAEA used for
     * statistical applications at any scale.
     */
    public const EPSG_ETRS89_EXTENDED_LCC_EUROPE = 'urn:ogc:def:crs:EPSG::3034';

    /**
     * @deprecated use EPSG_ETRS89_FRO_2008_FAROE_LAMBERT instead
     */
    public const EPSG_ETRS89_FAROE_LAMBERT = 'urn:ogc:def:crs:EPSG::3145';

    /**
     * @deprecated use EPSG_ETRS89_FRO_2008_FAROE_TM instead
     */
    public const EPSG_ETRS89_FAROE_TM = 'urn:ogc:def:crs:EPSG::5316';

    /**
     * ETRS89-FIN [EUREF-FIN] / ETRS-GK19FIN
     * Extent: Finland - onshore west of 19°30'E
     * Withdrawn and replaced in 2009 by ETRS89-FIN [EUREF-FIN] / GK19FIN (CRS code 3873).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK19FIN = 'urn:ogc:def:crs:EPSG::3126';

    /**
     * ETRS89-FIN [EUREF-FIN] / ETRS-GK20FIN
     * Extent: Finland - onshore between 19°30'E and 20°30'E
     * Withdrawn and replaced in 2009 by ETRS89-FIN [EUREF-FIN] / GK20FIN (CRS code 3874).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK20FIN = 'urn:ogc:def:crs:EPSG::3127';

    /**
     * ETRS89-FIN [EUREF-FIN] / ETRS-GK21FIN
     * Extent: Finland - onshore between 20°30'E and 21°30'E
     * Withdrawn and replaced in 2009 by ETRS89-FIN [EUREF-FIN] / GK21FIN (CRS code 3875).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK21FIN = 'urn:ogc:def:crs:EPSG::3128';

    /**
     * ETRS89-FIN [EUREF-FIN] / ETRS-GK22FIN
     * Extent: Finland - onshore between 21°30'E and 22°30'E
     * Withdrawn and replaced in 2009 by ETRS89-FIN [EUREF-FIN] / GK22FIN (CRS code 3876).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK22FIN = 'urn:ogc:def:crs:EPSG::3129';

    /**
     * ETRS89-FIN [EUREF-FIN] / ETRS-GK23FIN
     * Extent: Finland - onshore between 22°30'E and 23°30'E
     * Withdrawn and replaced in 2009 by ETRS89-FIN [EUREF-FIN] / GK23FIN (CRS code 3877).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK23FIN = 'urn:ogc:def:crs:EPSG::3130';

    /**
     * ETRS89-FIN [EUREF-FIN] / ETRS-GK24FIN
     * Extent: Finland - onshore between 23°30'E and 24°30'E
     * Withdrawn and replaced in 2009 by ETRS89-FIN [EUREF-FIN] / GK24FIN (CRS code 3878).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK24FIN = 'urn:ogc:def:crs:EPSG::3131';

    /**
     * ETRS89-FIN [EUREF-FIN] / ETRS-GK25FIN
     * Extent: Finland - onshore between 24°30'E and 25°30'E
     * Withdrawn and replaced in 2009 by ETRS89-FIN [EUREF-FIN] / GK25FIN (CRS code 3879).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK25FIN = 'urn:ogc:def:crs:EPSG::3132';

    /**
     * ETRS89-FIN [EUREF-FIN] / ETRS-GK26FIN
     * Extent: Finland - onshore between 25°30'E and 26°30'E
     * Withdrawn and replaced in 2009 by ETRS89-FIN [EUREF-FIN] / GK26FIN (CRS code 3880).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK26FIN = 'urn:ogc:def:crs:EPSG::3133';

    /**
     * ETRS89-FIN [EUREF-FIN] / ETRS-GK27FIN
     * Extent: Finland - onshore between 26°30'E and 27°30'E
     * Withdrawn and replaced in 2009 by ETRS89-FIN [EUREF-FIN] / GK27FIN (CRS code 3881).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK27FIN = 'urn:ogc:def:crs:EPSG::3134';

    /**
     * ETRS89-FIN [EUREF-FIN] / ETRS-GK28FIN
     * Extent: Finland - onshore between 27°30'E and 28°30'E
     * Withdrawn and replaced in 2009 by ETRS89-FIN [EUREF-FIN] / GK28FIN (CRS code 3882).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK28FIN = 'urn:ogc:def:crs:EPSG::3135';

    /**
     * ETRS89-FIN [EUREF-FIN] / ETRS-GK29FIN
     * Extent: Finland - between 28°30'E and 29°30'E
     * Withdrawn and replaced in 2009 by ETRS89-FIN [EUREF-FIN] / GK29FIN (CRS code 3883).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK29FIN = 'urn:ogc:def:crs:EPSG::3136';

    /**
     * ETRS89-FIN [EUREF-FIN] / ETRS-GK30FIN
     * Extent: Finland - between 29°30'E and 30°30'E
     * Withdrawn and replaced in 2009 by ETRS89-FIN [EUREF-FIN] / GK30FIN (CRS code 3884).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK30FIN = 'urn:ogc:def:crs:EPSG::3137';

    /**
     * ETRS89-FIN [EUREF-FIN] / ETRS-GK31FIN
     * Extent: Finland - east of 30°30'E
     * Withdrawn and replaced in 2009 by ETRS89-FIN [EUREF-FIN] / GK31FIN (CRS code 3885).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK31FIN = 'urn:ogc:def:crs:EPSG::3138';

    /**
     * ETRS89-FIN [EUREF-FIN] / GK19FIN
     * Extent: Finland - nominally onshore west of 19°30'E but may be used in adjacent areas to east if a municipality
     * chooses to use one zone over its whole extent
     * Replaces ETRS89-FIN [EUREF-FIN] / ETRS-GK19FIN (CRS code 3126). (For medium scale mapping and country-wide work
     * use either ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E), code 5048, or its more generally used replacement with axes
     * reversed ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N), code 3067).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_GK19FIN = 'urn:ogc:def:crs:EPSG::3873';

    /**
     * ETRS89-FIN [EUREF-FIN] / GK20FIN
     * Extent: Finland - nominally onshore between 19°30'E and 20°30'E but may be used in adjacent areas if a
     * municipality chooses to use one zone over its whole extent
     * Replaces ETRS89-FIN [EUREF-FIN] / ETRS-GK20FIN (CRS code 3127). (For medium scale mapping and country-wide work
     * use either ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E), code 5048, or its more generally used replacement with axes
     * reversed ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N), code 3067).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_GK20FIN = 'urn:ogc:def:crs:EPSG::3874';

    /**
     * ETRS89-FIN [EUREF-FIN] / GK21FIN
     * Extent: Finland - nominally onshore between 20°30'E and 21°30'E but may be used in adjacent areas if a
     * municipality chooses to use one zone over its whole extent
     * Replaces ETRS89-FIN [EUREF-FIN] / ETRS-GK21FIN (CRS code 3128). (For medium scale mapping and country-wide work
     * use either ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E), code 5048, or its more generally used replacement with axes
     * reversed ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N), code 3067).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_GK21FIN = 'urn:ogc:def:crs:EPSG::3875';

    /**
     * ETRS89-FIN [EUREF-FIN] / GK22FIN
     * Extent: Finland - nominally onshore between 21°30'E and 22°30'E but may be used in adjacent areas if a
     * municipality chooses to use one zone over its whole extent
     * Replaces ETRS89-FIN [EUREF-FIN] / ETRS-GK22FIN (CRS code 3129). (For medium scale mapping and country-wide work
     * use either ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E), code 5048, or its more generally used replacement with axes
     * reversed ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N), code 3067).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_GK22FIN = 'urn:ogc:def:crs:EPSG::3876';

    /**
     * ETRS89-FIN [EUREF-FIN] / GK23FIN
     * Extent: Finland - nominally onshore between 22°30'E and 23°30'E but may be used in adjacent areas if a
     * municipality chooses to use one zone over its whole extent
     * Replaces ETRS89-FIN [EUREF-FIN] / ETRS-GK23FIN (CRS code 3130). (For medium scale mapping and country-wide work
     * use either ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E), code 5048, or its more generally used replacement with axes
     * reversed ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N), code 3067).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_GK23FIN = 'urn:ogc:def:crs:EPSG::3877';

    /**
     * ETRS89-FIN [EUREF-FIN] / GK24FIN
     * Extent: Finland - nominally onshore between 23°30'E and 24°30'E but may be used in adjacent areas if a
     * municipality chooses to use one zone over its whole extent
     * Replaces ETRS89-FIN [EUREF-FIN] / ETRS-GK24FIN (CRS code 3131). (For medium scale mapping and country-wide work
     * use either ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E), code 5048, or its more generally used replacement with axes
     * reversed ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N), code 3067).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_GK24FIN = 'urn:ogc:def:crs:EPSG::3878';

    /**
     * ETRS89-FIN [EUREF-FIN] / GK25FIN
     * Extent: Finland - nominally onshore between 24°30'E and 25°30'E but may be used in adjacent areas if a
     * municipality chooses to use one zone over its whole extent
     * Replaces ETRS89-FIN [EUREF-FIN] / ETRS-GK25FIN (CRS code 3132). (For medium scale mapping and country-wide work
     * use either ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E), code 5048, or its more generally used replacement with axes
     * reversed ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N), code 3067).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_GK25FIN = 'urn:ogc:def:crs:EPSG::3879';

    /**
     * ETRS89-FIN [EUREF-FIN] / GK26FIN
     * Extent: Finland - nominally onshore between 25°30'E and 26°30'E but may be used in adjacent areas if a
     * municipality chooses to use one zone over its whole extent
     * Replaces ETRS89-FIN [EUREF-FIN] / ETRS-GK26FIN (CRS code 3133). (For medium scale mapping and country-wide work
     * use either ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E), code 5048, or its more generally used replacement with axes
     * reversed ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N), code 3067).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_GK26FIN = 'urn:ogc:def:crs:EPSG::3880';

    /**
     * ETRS89-FIN [EUREF-FIN] / GK27FIN
     * Extent: Finland - nominally onshore between 26°30'E and 27°30'E but may be used in adjacent areas if a
     * municipality chooses to use one zone over its whole extent
     * Replaces ETRS89-FIN [EUREF-FIN] / ETRS-GK27FIN (CRS code 3134). (For medium scale mapping and country-wide work
     * use either ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E), code 5048, or its more generally used replacement with axes
     * reversed ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N), code 3067).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_GK27FIN = 'urn:ogc:def:crs:EPSG::3881';

    /**
     * ETRS89-FIN [EUREF-FIN] / GK28FIN
     * Extent: Finland - nominally onshore between 27°30'E and 28°30'E but may be used in adjacent areas if a
     * municipality chooses to use one zone over its whole extent
     * Replaces ETRS89-FIN [EUREF-FIN] / ETRS-GK28FIN (CRS code 3135). (For medium scale mapping and country-wide work
     * use either ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E), code 5048, or its more generally used replacement with axes
     * reversed ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N), code 3067).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_GK28FIN = 'urn:ogc:def:crs:EPSG::3882';

    /**
     * ETRS89-FIN [EUREF-FIN] / GK29FIN
     * Extent: Finland - nominally between 28°30'E and 29°30'E but may be used in adjacent areas if a municipality
     * chooses to use one zone over its whole extent
     * Replaces ETRS89-FIN [EUREF-FIN] / ETRS-GK29FIN (CRS code 3136). (For medium scale mapping and country-wide work
     * use either ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E), code 5048, or its more generally used replacement with axes
     * reversed ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N), code 3067).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_GK29FIN = 'urn:ogc:def:crs:EPSG::3883';

    /**
     * ETRS89-FIN [EUREF-FIN] / GK30FIN
     * Extent: Finland - nominally between 29°30'E and 30°30'E but may be used in adjacent areas if a municipality
     * chooses to use one zone over its whole extent
     * Replaces ETRS89-FIN [EUREF-FIN] / ETRS-GK30FIN (CRS code 3137). (For medium scale mapping and country-wide work
     * use either ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E), code 5048, or its more generally used replacement with axes
     * reversed ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N), code 3067).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_GK30FIN = 'urn:ogc:def:crs:EPSG::3884';

    /**
     * ETRS89-FIN [EUREF-FIN] / GK31FIN
     * Extent: Finland - nominally east of 30°30'E but may be used in adjacent areas to west if a municipality chooses
     * to use one zone over its whole extent
     * Replaces ETRS89-FIN [EUREF-FIN] / ETRS-GK31FIN (CRS code 3138). (For medium scale mapping and country-wide work
     * use either ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E), code 5048, or its more generally used replacement with axes
     * reversed ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N), code 3067).
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_GK31FIN = 'urn:ogc:def:crs:EPSG::3885';

    /**
     * ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N)
     * Extent: Finland, Finland - between 24°E and 30°E
     * ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N) is identical to ETRS89 / UTM zone 35N (code 25835) in Finland but with
     * area of use extended to cover all country. Now used in preference to ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E) (code
     * 5048) in which coordinate axes are northing-easting.
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_TM35FIN_E_N = 'urn:ogc:def:crs:EPSG::3067';

    /**
     * ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E)
     * Extent: Finland
     * ETRS89-FIN [EUREF-FIN] / TM35FIN(N,E) is identical to ETRS89 / UTM zone 35N (N,E) (code 3047) in Finland but
     * with use extended to cover all country. Use now generally replaced by ETRS89-FIN [EUREF-FIN] / TM35FIN(E,N) (CRS
     * code 3067) in which coordinate axes are easting-northing.
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_TM35FIN_N_E = 'urn:ogc:def:crs:EPSG::5048';

    /**
     * ETRS89-FIN [EUREF-FIN] / UTM zone 34N
     * Extent: Finland - west of 24°E.
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_UTM_ZONE_34N = 'urn:ogc:def:crs:EPSG::10699';

    /**
     * ETRS89-FIN [EUREF-FIN] / UTM zone 36N
     * Extent: Finland - east of 30°E.
     */
    public const EPSG_ETRS89_FIN_EUREF_FIN_UTM_ZONE_36N = 'urn:ogc:def:crs:EPSG::10702';

    /**
     * ETRS89-FRA [RGF93 v1] / CC42
     * Extent: France onshore - mainland south of 43°N and Corsica.
     */
    public const EPSG_ETRS89_FRA_RGF93_V1_CC42 = 'urn:ogc:def:crs:EPSG::3942';

    /**
     * ETRS89-FRA [RGF93 v1] / CC43
     * Extent: France - mainland onshore south of 44°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V1_CC43 = 'urn:ogc:def:crs:EPSG::3943';

    /**
     * ETRS89-FRA [RGF93 v1] / CC44
     * Extent: France - mainland onshore between 43°N and 45°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V1_CC44 = 'urn:ogc:def:crs:EPSG::3944';

    /**
     * ETRS89-FRA [RGF93 v1] / CC45
     * Extent: France - mainland onshore between 44°N and 46°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V1_CC45 = 'urn:ogc:def:crs:EPSG::3945';

    /**
     * ETRS89-FRA [RGF93 v1] / CC46
     * Extent: France - mainland onshore between 45°N and 47°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V1_CC46 = 'urn:ogc:def:crs:EPSG::3946';

    /**
     * ETRS89-FRA [RGF93 v1] / CC47
     * Extent: France - mainland onshore between 46°N and 48°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V1_CC47 = 'urn:ogc:def:crs:EPSG::3947';

    /**
     * ETRS89-FRA [RGF93 v1] / CC48
     * Extent: France - mainland onshore between 47°N and 49°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V1_CC48 = 'urn:ogc:def:crs:EPSG::3948';

    /**
     * ETRS89-FRA [RGF93 v1] / CC49
     * Extent: France - mainland onshore between 48°N and 50°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V1_CC49 = 'urn:ogc:def:crs:EPSG::3949';

    /**
     * ETRS89-FRA [RGF93 v1] / CC50
     * Extent: France - mainland onshore north of 49°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V1_CC50 = 'urn:ogc:def:crs:EPSG::3950';

    /**
     * ETRS89-FRA [RGF93 v1] / Lambert-93
     * Extent: France, mainland and Corsica (France métropolitaine including Corsica).
     */
    public const EPSG_ETRS89_FRA_RGF93_V1_LAMBERT_93 = 'urn:ogc:def:crs:EPSG::2154';

    /**
     * ETRS89-FRA [RGF93 v2b] / CC42
     * Extent: France onshore - mainland south of 43°N and Corsica.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2B_CC42 = 'urn:ogc:def:crs:EPSG::9842';

    /**
     * ETRS89-FRA [RGF93 v2b] / CC43
     * Extent: France - mainland onshore south of 44°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2B_CC43 = 'urn:ogc:def:crs:EPSG::9843';

    /**
     * ETRS89-FRA [RGF93 v2b] / CC44
     * Extent: France - mainland onshore between 43°N and 45°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2B_CC44 = 'urn:ogc:def:crs:EPSG::9844';

    /**
     * ETRS89-FRA [RGF93 v2b] / CC45
     * Extent: France - mainland onshore between 44°N and 46°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2B_CC45 = 'urn:ogc:def:crs:EPSG::9845';

    /**
     * ETRS89-FRA [RGF93 v2b] / CC46
     * Extent: France - mainland onshore between 45°N and 47°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2B_CC46 = 'urn:ogc:def:crs:EPSG::9846';

    /**
     * ETRS89-FRA [RGF93 v2b] / CC47
     * Extent: France - mainland onshore between 46°N and 48°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2B_CC47 = 'urn:ogc:def:crs:EPSG::9847';

    /**
     * ETRS89-FRA [RGF93 v2b] / CC48
     * Extent: France - mainland onshore between 47°N and 49°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2B_CC48 = 'urn:ogc:def:crs:EPSG::9848';

    /**
     * ETRS89-FRA [RGF93 v2b] / CC49
     * Extent: France - mainland onshore between 48°N and 50°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2B_CC49 = 'urn:ogc:def:crs:EPSG::9849';

    /**
     * ETRS89-FRA [RGF93 v2b] / CC50
     * Extent: France - mainland onshore north of 49°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2B_CC50 = 'urn:ogc:def:crs:EPSG::9850';

    /**
     * ETRS89-FRA [RGF93 v2b] / Lambert-93
     * Extent: France, mainland and Corsica (France métropolitaine including Corsica).
     */
    public const EPSG_ETRS89_FRA_RGF93_V2B_LAMBERT_93 = 'urn:ogc:def:crs:EPSG::9794';

    /**
     * ETRS89-FRA [RGF93 v2] / CC42
     * Extent: France onshore - mainland south of 43°N and Corsica.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2_CC42 = 'urn:ogc:def:crs:EPSG::9822';

    /**
     * ETRS89-FRA [RGF93 v2] / CC43
     * Extent: France - mainland onshore south of 44°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2_CC43 = 'urn:ogc:def:crs:EPSG::9823';

    /**
     * ETRS89-FRA [RGF93 v2] / CC44
     * Extent: France - mainland onshore between 43°N and 45°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2_CC44 = 'urn:ogc:def:crs:EPSG::9824';

    /**
     * ETRS89-FRA [RGF93 v2] / CC45
     * Extent: France - mainland onshore between 44°N and 46°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2_CC45 = 'urn:ogc:def:crs:EPSG::9825';

    /**
     * ETRS89-FRA [RGF93 v2] / CC46
     * Extent: France - mainland onshore between 45°N and 47°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2_CC46 = 'urn:ogc:def:crs:EPSG::9826';

    /**
     * ETRS89-FRA [RGF93 v2] / CC47
     * Extent: France - mainland onshore between 46°N and 48°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2_CC47 = 'urn:ogc:def:crs:EPSG::9827';

    /**
     * ETRS89-FRA [RGF93 v2] / CC48
     * Extent: France - mainland onshore between 47°N and 49°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2_CC48 = 'urn:ogc:def:crs:EPSG::9828';

    /**
     * ETRS89-FRA [RGF93 v2] / CC49
     * Extent: France - mainland onshore between 48°N and 50°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2_CC49 = 'urn:ogc:def:crs:EPSG::9829';

    /**
     * ETRS89-FRA [RGF93 v2] / CC50
     * Extent: France - mainland onshore north of 49°N.
     */
    public const EPSG_ETRS89_FRA_RGF93_V2_CC50 = 'urn:ogc:def:crs:EPSG::9830';

    /**
     * ETRS89-FRA [RGF93 v2] / Lambert-93
     * Extent: France, mainland and Corsica (France métropolitaine including Corsica).
     */
    public const EPSG_ETRS89_FRA_RGF93_V2_LAMBERT_93 = 'urn:ogc:def:crs:EPSG::9793';

    /**
     * ETRS89-FRO [2008] / Faroe Lambert
     * Extent: Faroe Islands - onshore
     * Replaces ED50 / UTM zone 29N for topographic mapping. For cadastral survey see fk89 (CRS code 3173).
     */
    public const EPSG_ETRS89_FRO_2008_FAROE_LAMBERT = 'urn:ogc:def:crs:EPSG::3145';

    /**
     * ETRS89-FRO [2008] / Faroe TM
     * Extent: Faroe Islands
     * Introduced in 2010. For topographic mapping see ETRS89-FRO [2008] / Faroe Lambert (CRS code 3145). For cadastral
     * survey see fk89 (CRS code 3173). In due course this CRS (5316) is expected to replace these other CRSs.
     */
    public const EPSG_ETRS89_FRO_2008_FAROE_TM = 'urn:ogc:def:crs:EPSG::5316';

    /**
     * ETRS89 / Gauss-Kruger CM 9E
     * Extent: Germany - Hamburg, including Neuwerk, Nigehörn, Scharhörn and surrounding maritime area
     * See ETRS89/DREF91/2016 / 3-degree Gauss-Kruger zone 3 (CRS code 10285) for an alternative based on the German
     * national realization of ETRS89.
     */
    public const EPSG_ETRS89_GAUSS_KRUGER_CM_9E = 'urn:ogc:def:crs:EPSG::8395';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK19FIN instead
     */
    public const EPSG_ETRS89_GK19FIN = 'urn:ogc:def:crs:EPSG::3873';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK20FIN instead
     */
    public const EPSG_ETRS89_GK20FIN = 'urn:ogc:def:crs:EPSG::3874';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK21FIN instead
     */
    public const EPSG_ETRS89_GK21FIN = 'urn:ogc:def:crs:EPSG::3875';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK22FIN instead
     */
    public const EPSG_ETRS89_GK22FIN = 'urn:ogc:def:crs:EPSG::3876';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK23FIN instead
     */
    public const EPSG_ETRS89_GK23FIN = 'urn:ogc:def:crs:EPSG::3877';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK24FIN instead
     */
    public const EPSG_ETRS89_GK24FIN = 'urn:ogc:def:crs:EPSG::3878';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK25FIN instead
     */
    public const EPSG_ETRS89_GK25FIN = 'urn:ogc:def:crs:EPSG::3879';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK26FIN instead
     */
    public const EPSG_ETRS89_GK26FIN = 'urn:ogc:def:crs:EPSG::3880';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK27FIN instead
     */
    public const EPSG_ETRS89_GK27FIN = 'urn:ogc:def:crs:EPSG::3881';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK28FIN instead
     */
    public const EPSG_ETRS89_GK28FIN = 'urn:ogc:def:crs:EPSG::3882';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK29FIN instead
     */
    public const EPSG_ETRS89_GK29FIN = 'urn:ogc:def:crs:EPSG::3883';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK30FIN instead
     */
    public const EPSG_ETRS89_GK30FIN = 'urn:ogc:def:crs:EPSG::3884';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK31FIN instead
     */
    public const EPSG_ETRS89_GK31FIN = 'urn:ogc:def:crs:EPSG::3885';

    /**
     * ETRS89-GRC [HTRS07] / TM07
     * Extent: Greece - onshore west of 28°51'E.
     */
    public const EPSG_ETRS89_GRC_HTRS07_TM07 = 'urn:ogc:def:crs:EPSG::12195';

    /**
     * ETRS89-GRC [HTRS07] / TM07 Kastellorizo
     * Extent: Greece - onshore east of 28°51'E - Kastellorizo.
     */
    public const EPSG_ETRS89_GRC_HTRS07_TM07_KASTELLORIZO = 'urn:ogc:def:crs:EPSG::12197';

    /**
     * ETRS89 / Guernsey Grid
     * Extent: Channel Islands - Guernsey, Alderney, Sark, Herm, Brecqhou, Jethou, Lihou
     * Replaced ED50 / UTM zone 30N with effect from 1996.
     */
    public const EPSG_ETRS89_GUERNSEY_GRID = 'urn:ogc:def:crs:EPSG::3108';

    /**
     * ETRS89-HRV [HTRS96] / Croatia LCC
     * Extent: Croatia.
     */
    public const EPSG_ETRS89_HRV_HTRS96_CROATIA_LCC = 'urn:ogc:def:crs:EPSG::3766';

    /**
     * ETRS89-HRV [HTRS96] / Croatia TM
     * Extent: Croatia - onshore.
     */
    public const EPSG_ETRS89_HRV_HTRS96_CROATIA_TM = 'urn:ogc:def:crs:EPSG::3765';

    /**
     * ETRS89-HRV [HTRS96] / UTM zone 33N
     * Extent: Croatia - west of 18°E.
     */
    public const EPSG_ETRS89_HRV_HTRS96_UTM_ZONE_33N = 'urn:ogc:def:crs:EPSG::3767';

    /**
     * ETRS89-HRV [HTRS96] / UTM zone 34N
     * Extent: Croatia - east of 18°E.
     */
    public const EPSG_ETRS89_HRV_HTRS96_UTM_ZONE_34N = 'urn:ogc:def:crs:EPSG::3768';

    /**
     * ETRS89-IRE [ETRF2000] / Irish Transverse Mercator
     * Extent: Ireland - onshore. UK - Northern Ireland (Ulster) - onshore
     * Replaces TM75 / Irish Grid (code 29903) from 1/1/2001.
     */
    public const EPSG_ETRS89_IRE_ETRF2000_IRISH_TRANSVERSE_MERCATOR = 'urn:ogc:def:crs:EPSG::2157';

    /**
     * ETRS89-IRE [ETRF2000] / UTM zone 29N
     * Extent: Ireland - onshore. UK - Northern Ireland (Ulster) - onshore.
     */
    public const EPSG_ETRS89_IRE_ETRF2000_UTM_ZONE_29N = 'urn:ogc:def:crs:EPSG::2158';

    /**
     * ETRS89-ITA [IGM95] / UTM zone 32N
     * Extent: Italy - west of 12°E
     * Replaced by ETRS89-ITA [RDN2008] / UTM zone 32N (CRS codes 6707 and 7791) from 2011-11-10.
     */
    public const EPSG_ETRS89_ITA_IGM95_UTM_ZONE_32N = 'urn:ogc:def:crs:EPSG::3064';

    /**
     * ETRS89-ITA [IGM95] / UTM zone 33N
     * Extent: Italy - between 12°E and 18°E including San Marino and Vatican City State
     * Replaced by ETRS89-ITA [RDN2008]  / UTM zone 33N and ETRS89-ITA [RDN2008]  / UTM zone 34N (CRS codes 6708-09 and
     * 7792-93) from 2011-11-10.
     */
    public const EPSG_ETRS89_ITA_IGM95_UTM_ZONE_33N = 'urn:ogc:def:crs:EPSG::3065';

    /**
     * ETRS89-ITA [IGM95] / UTM zone 34N
     * Extent: Italy - east of 18°E
     * Replaced by ETRS89-ITA [RDN2008] / UTM zone 34N (CRS codes 6709 and 7793) from 2011-11-10.
     */
    public const EPSG_ETRS89_ITA_IGM95_UTM_ZONE_34N = 'urn:ogc:def:crs:EPSG::9716';

    /**
     * ETRS89-ITA [RDN2008] / Italy zone (E-N)
     * Extent: Italy
     * Used by public and private agencies that need a single projected CRS for all Italian territory. See ETRS89-ITA
     * [RDN2008] / Italy zone (N-E) (CRS code 6875) for similar CRS with north-east axis order.
     */
    public const EPSG_ETRS89_ITA_RDN2008_ITALY_ZONE_E_N = 'urn:ogc:def:crs:EPSG::7794';

    /**
     * ETRS89-ITA [RDN2008] / Italy zone (N-E)
     * Extent: Italy
     * Used by public and private agencies that need a single projected CRS for all Italian territory. See ETRS89-ITA
     * [RDN2008] / Italy zone (E-N) (CRS code 7794) for similar CRS with east-north axis order used for GIS purposes.
     */
    public const EPSG_ETRS89_ITA_RDN2008_ITALY_ZONE_N_E = 'urn:ogc:def:crs:EPSG::6875';

    /**
     * ETRS89-ITA [RDN2008] / UTM zone 32N
     * Extent: Italy - west of 12°E
     * Replaces ETRS89-ITA [IGM95] / UTM zone 32N (CRS code 3064) from 2011-11-10. See ETRS89-ITA [RDN2008] / UTM zone
     * 32N (N-E) (CRS code 6707) for similar CRS with north-east axis order used for topographic mapping and
     * engineering purposes.
     */
    public const EPSG_ETRS89_ITA_RDN2008_UTM_ZONE_32N = 'urn:ogc:def:crs:EPSG::7791';

    /**
     * ETRS89-ITA [RDN2008] / UTM zone 32N (N-E)
     * Extent: Italy - west of 12°E
     * Replaces ETRS89-ITA [IGM95] / UTM zone 32N (CRS code 3064) from 2011-11-10. See ETRS89-ITA [RDN2008] / UTM zone
     * 32N (CRS code 7791) for similar CRS with east-north axis order used for GIS purposes.
     */
    public const EPSG_ETRS89_ITA_RDN2008_UTM_ZONE_32N_N_E = 'urn:ogc:def:crs:EPSG::6707';

    /**
     * ETRS89-ITA [RDN2008] / UTM zone 33N
     * Extent: Italy - between 12°E and 18°E including San Marino and Vatican City State
     * Replaces ETRS89-ITA [IGM95] / UTM zone 33N (CRS code 3065) west of 18°E from 2011-11-10. See ETRS89-ITA
     * [RDN2008] / UTM zone 33N (N-E) (CRS code 6708) for similar CRS with north-east axis order used for topographic
     * mapping and engineering purposes.
     */
    public const EPSG_ETRS89_ITA_RDN2008_UTM_ZONE_33N = 'urn:ogc:def:crs:EPSG::7792';

    /**
     * ETRS89-ITA [RDN2008] / UTM zone 33N (N-E)
     * Extent: Italy - between 12°E and 18°E including San Marino and Vatican City State
     * Replaces ETRS89-ITA [IGM95] / UTM zone 33N (CRS code 3065) west of 18°E from 2011-11-10. See ETRS89-ITA
     * [RDN2008] / UTM zone 33N (CRS code 7792) for similar CRS with east-north axis order used for GIS purposes.
     */
    public const EPSG_ETRS89_ITA_RDN2008_UTM_ZONE_33N_N_E = 'urn:ogc:def:crs:EPSG::6708';

    /**
     * ETRS89-ITA [RDN2008] / UTM zone 34N
     * Extent: Italy - east of 18°E
     * Replaces ETRS89-ITA [IGM95] / UTM zone 33N (CRS code 3065) east of 18°E from 2011-11-10. See ETRS89-ITA
     * [RDN2008] / UTM zone 34N (N-E) (CRS code 6709) for similar CRS with north-east axis order used for topographic
     * mapping and engineering purposes.
     */
    public const EPSG_ETRS89_ITA_RDN2008_UTM_ZONE_34N = 'urn:ogc:def:crs:EPSG::7793';

    /**
     * ETRS89-ITA [RDN2008] / UTM zone 34N (N-E)
     * Extent: Italy - east of 18°E
     * Replaces ETRS89-ITA [IGM95] / UTM zone 33N (CRS code 3065) east of 18°E from 2011-11-10. See ETRS89-ITA
     * [RDN2008] / UTM zone 34N (CRS code 7793) for similar CRS with east-north axis order used for GIS purposes.
     */
    public const EPSG_ETRS89_ITA_RDN2008_UTM_ZONE_34N_N_E = 'urn:ogc:def:crs:EPSG::6709';

    /**
     * ETRS89-ITA [RDN2008] / Zone 12 (E-N)
     * Extent: Italy
     * Used in some Italian Departments whose territory falls in both zones 32 and 33 (i.e. crosses the 12°E
     * meridian). See ETRS89-ITA [RDN2008] / Zone 12 (N-E) (CRS code 6876) for similar CRS with north-east axis order
     * used for topographic mapping and engineering purposes.
     */
    public const EPSG_ETRS89_ITA_RDN2008_ZONE_12_E_N = 'urn:ogc:def:crs:EPSG::7795';

    /**
     * ETRS89-ITA [RDN2008] / Zone 12 (N-E)
     * Extent: Italy
     * Used in some Italian Departments whose territory falls in both UTM zones 32N and 33N (i.e. crosses the meridan
     * of 12°E). See ETRS89-ITA [RDN2008] / Zone 12 (E-N) (CRS code 7795) for similar CRS with east-north axis order
     * used for GIS purposes.
     */
    public const EPSG_ETRS89_ITA_RDN2008_ZONE_12_N_E = 'urn:ogc:def:crs:EPSG::6876';

    /**
     * ETRS89 / Jersey Transverse Mercator
     * Extent: Channel Islands - Jersey, Les Ecrehos and Les Minquiers
     * Effective from January 1st 2005.
     */
    public const EPSG_ETRS89_JERSEY_TRANSVERSE_MERCATOR = 'urn:ogc:def:crs:EPSG::3109';

    /**
     * ETRS89 / Kp2000 Bornholm
     * Extent: Denmark - Bornholm onshore
     * Replaces System 45. For engineering survey and construction ETRS89 / DKTM4 (code 4096) is also used. For medium
     * and small scale topographic mapping and cadastre ETRS89 / UTM zone 33N (code 25833) is used.
     */
    public const EPSG_ETRS89_KP2000_BORNHOLM = 'urn:ogc:def:crs:EPSG::2198';

    /**
     * ETRS89 / Kp2000 Jutland
     * Extent: Denmark - Jutland and Funen - onshore
     * Replaces System 34 Jutland zone. For engineering survey and construction ETRS89 / DKTM (CRS codes 4093-94) are
     * also used. For medium and small scale topographic mapping and cadastre ETRS89 / UTM zone 32N (code 25832) is
     * used.
     */
    public const EPSG_ETRS89_KP2000_JUTLAND = 'urn:ogc:def:crs:EPSG::2196';

    /**
     * ETRS89 / Kp2000 Zealand
     * Extent: Denmark - Zealand and Lolland (onshore)
     * Replaces System 34 Zealand zone. For engineering survey and construction ETRS89 / DKTM3 (CRS code 4095) is also
     * used. For medium and small scale topographic mapping and cadastre ETRS89 / UTM zones 32N and 33N (CRS codes
     * 25832-33) are used.
     */
    public const EPSG_ETRS89_KP2000_ZEALAND = 'urn:ogc:def:crs:EPSG::2197';

    /**
     * ETRS89 / LCC Germany (E-N)
     * Extent: Germany - onshore - states of Baden-Wurtemberg, Bayern, Berlin, Brandenburg, Bremen, Hamburg, Hessen,
     * Mecklenburg-Vorpommern, Niedersachsen, Nordrhein-Westfalen, Rheinland-Pfalz, Saarland, Sachsen, Sachsen-Anhalt,
     * Schleswig-Holstein, Thuringen
     * See ETRS89 / LCC Germany (N-E) (CRS code 4839) for similar CRS but with alternative axis order.
     */
    public const EPSG_ETRS89_LCC_GERMANY_E_N = 'urn:ogc:def:crs:EPSG::5243';

    /**
     * ETRS89 / LCC Germany (N-E)
     * Extent: Germany - onshore - states of Baden-Wurtemberg, Bayern, Berlin, Brandenburg, Bremen, Hamburg, Hessen,
     * Mecklenburg-Vorpommern, Niedersachsen, Nordrhein-Westfalen, Rheinland-Pfalz, Saarland, Sachsen, Sachsen-Anhalt,
     * Schleswig-Holstein, Thuringen
     * Variant for Germany of ETRS89 / LCC Europe (CRS code 3034). See ETRS89 / LCC Germany (E-N) (CRS code 5243) for
     * similar CRS but with alternative axis order.
     */
    public const EPSG_ETRS89_LCC_GERMANY_N_E = 'urn:ogc:def:crs:EPSG::4839';

    /**
     * ETRS89-LTU [LKS94] / Lithuania TM
     * Extent: Lithuania
     * LKS94 / TM Baltic (CRS code 25884) used for medium and small scale applications.
     */
    public const EPSG_ETRS89_LTU_LKS94_LITHUANIA_TM = 'urn:ogc:def:crs:EPSG::3346';

    /**
     * ETRS89-LVA [LKS-2020] / Latvia TM
     * Extent: Latvia
     * Replaces ETRS89-LVA [LKS-92] / Latvia TM (CRS code 3059) from 2026-10-01.
     */
    public const EPSG_ETRS89_LVA_LKS_2020_LATVIA_TM = 'urn:ogc:def:crs:EPSG::10306';

    /**
     * ETRS89-LVA [LKS-92] / Latvia TM
     * Extent: Latvia
     * Replaced by ETRS89-LVA [LKS-2020] / Latvia TM (CRS code 10306) from 2026-10-01. ETRS89 / TM Baltic (CRS code
     * 25884) used for medium and small scale applications across the Baltic states.
     */
    public const EPSG_ETRS89_LVA_LKS_92_LATVIA_TM = 'urn:ogc:def:crs:EPSG::3059';

    /**
     * ETRS89-MDA [MOLDREF99] / Moldova TM
     * Extent: Moldova
     * For mapping at 1:25,000 scale and smaller use WGS 84 / UTM (CRS codes 4037-38).
     */
    public const EPSG_ETRS89_MDA_MOLDREF99_MOLDOVA_TM = 'urn:ogc:def:crs:EPSG::4026';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 10
     * Extent: Norway - onshore - between 10°E and 11°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_10 = 'urn:ogc:def:crs:EPSG::5110';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 11
     * Extent: Norway - onshore - between 11°E and 12°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_11 = 'urn:ogc:def:crs:EPSG::5111';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 12
     * Extent: Norway - onshore - between 12°E and 13°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_12 = 'urn:ogc:def:crs:EPSG::5112';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 13
     * Extent: Norway - onshore - between 13°E and 14°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_13 = 'urn:ogc:def:crs:EPSG::5113';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 14
     * Extent: Norway - onshore - between 14°E and 15°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_14 = 'urn:ogc:def:crs:EPSG::5114';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 15
     * Extent: Norway - onshore - between 15°E and 16°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_15 = 'urn:ogc:def:crs:EPSG::5115';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 16
     * Extent: Norway - onshore - between 16°E and 17°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_16 = 'urn:ogc:def:crs:EPSG::5116';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 17
     * Extent: Norway - onshore - between 17°E and 18°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_17 = 'urn:ogc:def:crs:EPSG::5117';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 18
     * Extent: Norway - onshore - between 18°E and 19°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_18 = 'urn:ogc:def:crs:EPSG::5118';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 19
     * Extent: Norway - onshore - between 19°E and 20°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_19 = 'urn:ogc:def:crs:EPSG::5119';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 20
     * Extent: Norway - onshore - between 20°E and 21°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_20 = 'urn:ogc:def:crs:EPSG::5120';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 21
     * Extent: Norway - onshore - between 21°E and 22°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_21 = 'urn:ogc:def:crs:EPSG::5121';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 22
     * Extent: Norway - onshore - between 22°E and 23°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_22 = 'urn:ogc:def:crs:EPSG::5122';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 23
     * Extent: Norway - onshore - between 23°E and 24°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_23 = 'urn:ogc:def:crs:EPSG::5123';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 24
     * Extent: Norway - onshore - between 24°E and 25°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_24 = 'urn:ogc:def:crs:EPSG::5124';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 25
     * Extent: Norway - onshore - between 25°E and 26°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_25 = 'urn:ogc:def:crs:EPSG::5125';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 26
     * Extent: Norway - onshore - between 26°E and 27°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_26 = 'urn:ogc:def:crs:EPSG::5126';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 27
     * Extent: Norway - onshore - between 27°E and 28°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_27 = 'urn:ogc:def:crs:EPSG::5127';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 28
     * Extent: Norway - onshore - between 28°E and 29°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_28 = 'urn:ogc:def:crs:EPSG::5128';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 29
     * Extent: Norway - onshore - between 29°E and 30°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_29 = 'urn:ogc:def:crs:EPSG::5129';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 30
     * Extent: Norway - onshore - east of 30°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This is an
     * alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_30 = 'urn:ogc:def:crs:EPSG::5130';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 5
     * Extent: Norway - onshore - west of 6°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_5 = 'urn:ogc:def:crs:EPSG::5105';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 6
     * Extent: Norway - onshore - between 6°E and 7°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_6 = 'urn:ogc:def:crs:EPSG::5106';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 7
     * Extent: Norway - onshore - between 7°E and 8°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_7 = 'urn:ogc:def:crs:EPSG::5107';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 8
     * Extent: Norway - onshore - between 8°E and 9°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_8 = 'urn:ogc:def:crs:EPSG::5108';

    /**
     * ETRS89-NOR [EUREF89] / NTM zone 9
     * Extent: Norway - onshore - between 9°E and 10°E
     * EUREF89 / UTM is the projected CRS for Norway recommended by the Norwegian Mapping Authority. This CRS using NTM
     * is an alternative when UTM scale is too far from unity, in particular for construction projects.
     */
    public const EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_9 = 'urn:ogc:def:crs:EPSG::5109';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 30N
     * Extent: Norway including Svalbard - west of 0°E
     * CRS code 25830 based on any realization of ETRS89 may differ from this Norway-specific realization of ETRS89 by
     * a few centimetres. See ETRS89-NOR [EUREF89] / UTM zone 30N (N-E) (CRS code 11012) for alternative CRS with
     * north-east axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_30N = 'urn:ogc:def:crs:EPSG::11020';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 30N (N-E)
     * Extent: Norway including Svalbard - west of 0°E
     * See ETRS89-NOR [EUREF89] / UTM zone 30N (CRS code 11020) for alternative CRS with east-north axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_30N_N_E = 'urn:ogc:def:crs:EPSG::11012';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 31N
     * Extent: Norway including Svalbard between 0°E and 6°E
     * CRS code 25831 based on any realization of ETRS89 may differ from this Norway-specific realization of ETRS89 by
     * a few centimetres. See ETRS89-NOR [EUREF89] / UTM zone 31N (N-E) (CRS code 11013) for alternative CRS with
     * north-east axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_31N = 'urn:ogc:def:crs:EPSG::11021';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 31N (N-E)
     * Extent: Norway including Svalbard between 0°E and 6°E
     * See ETRS89-NOR [EUREF89] / UTM zone 31N (CRS code 11021) for alternative CRS with east-north axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_31N_N_E = 'urn:ogc:def:crs:EPSG::11013';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 32N
     * Extent: Norway including Svalbard south of 84°N between 6°E and 12°E
     * CRS code 25832 based on any realization of ETRS89 may differ from this Norway-specific realization of ETRS89 by
     * a few centimetres. See ETRS89-NOR [EUREF89] / UTM zone 32N (N-E) (CRS code 11014) for alternative CRS with
     * north-east axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_32N = 'urn:ogc:def:crs:EPSG::11022';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 32N (N-E)
     * Extent: Norway including Svalbard south of 84°N between 6°E and 12°E
     * See ETRS89-NOR [EUREF89] / UTM zone 32N (CRS code 11022) for alternative CRS with east-north axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_32N_N_E = 'urn:ogc:def:crs:EPSG::11014';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 33N
     * Extent: Norway including Svalbard south of 84°N between 12°E and 18°E
     * CRS code 25833 based on any realization of ETRS89 may differ from this Norway-specific realization of ETRS89 by
     * a few centimetres. See ETRS89-NOR [EUREF89] / UTM zone 33N (N-E) (CRS code 11015) for alternative CRS with
     * north-east axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_33N = 'urn:ogc:def:crs:EPSG::11023';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 33N (N-E)
     * Extent: Norway including Svalbard south of 84°N between 12°E and 18°E
     * See ETRS89-NOR [EUREF89] / UTM zone 33N (CRS code 11023) for alternative CRS with east-north axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_33N_N_E = 'urn:ogc:def:crs:EPSG::11015';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 34N
     * Extent: Norway including Svalbard south of 84°N between 18°E and 24°E
     * CRS code 25834 based on any realization of ETRS89 may differ from this Norway-specific realization of ETRS89 by
     * a few centimetres. See ETRS89-NOR [EUREF89] / UTM zone 34N (N-E) (CRS code 11016) for alternative CRS with
     * north-east axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_34N = 'urn:ogc:def:crs:EPSG::11024';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 34N (N-E)
     * Extent: Norway including Svalbard south of 84°N between 18°E and 24°E
     * See ETRS89-NOR [EUREF89] / UTM zone 34N (CRS code 11024) for alternative CRS with east-north axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_34N_N_E = 'urn:ogc:def:crs:EPSG::11016';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 35N
     * Extent: Norway including Svalbard south of 84°N between 24°E and 30°E
     * CRS code 25835 based on any realization of ETRS89 may differ from this Norway-specific realization of ETRS89 by
     * a few centimetres. See ETRS89-NOR [EUREF89] / UTM zone 35N (N-E) (CRS code 11017) for alternative CRS with
     * north-east axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_35N = 'urn:ogc:def:crs:EPSG::11025';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 35N (N-E)
     * Extent: Norway including Svalbard south of 84°N between 24°E and 30°E
     * See ETRS89-NOR [EUREF89] / UTM zone 35N (CRS code 11025) for alternative CRS with east-north axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_35N_N_E = 'urn:ogc:def:crs:EPSG::11017';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 36N
     * Extent: Norway including Svalbard south of 84°N between 30°E and 36°E
     * CRS code 25836 based on any realization of ETRS89 may differ from this Norway-specific realization of ETRS89 by
     * a few centimetres. See ETRS89-NOR [EUREF89] / UTM zone 36N (N-E) (CRS code 11018) for alternative CRS with
     * north-east axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_36N = 'urn:ogc:def:crs:EPSG::11026';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 36N (N-E)
     * Extent: Norway including Svalbard south of 84°N between 30°E and 36°E
     * See ETRS89-NOR [EUREF89] / UTM zone 36N (CRS code 11026) for alternative CRS with east-north axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_36N_N_E = 'urn:ogc:def:crs:EPSG::11018';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 37N
     * Extent: Norway including Svalbard - east of 36°E
     * CRS code 25837 based on any realization of ETRS89 may differ from this Norway-specific realization of ETRS89 by
     * a few centimetres. See ETRS89-NOR [EUREF89] / UTM zone 37N (N-E) (CRS code 11019) for alternative CRS with
     * north-east axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_37N = 'urn:ogc:def:crs:EPSG::11027';

    /**
     * ETRS89-NOR [EUREF89] / UTM zone 37N (N-E)
     * Extent: Norway including Svalbard - east of 36°E
     * See ETRS89-NOR [EUREF89] / UTM zone 37N (CRS code 11027) for alternative CRS with east-north axis order.
     */
    public const EPSG_ETRS89_NOR_EUREF89_UTM_ZONE_37N_N_E = 'urn:ogc:def:crs:EPSG::11019';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_10 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_10 = 'urn:ogc:def:crs:EPSG::5110';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_11 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_11 = 'urn:ogc:def:crs:EPSG::5111';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_12 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_12 = 'urn:ogc:def:crs:EPSG::5112';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_13 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_13 = 'urn:ogc:def:crs:EPSG::5113';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_14 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_14 = 'urn:ogc:def:crs:EPSG::5114';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_15 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_15 = 'urn:ogc:def:crs:EPSG::5115';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_16 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_16 = 'urn:ogc:def:crs:EPSG::5116';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_17 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_17 = 'urn:ogc:def:crs:EPSG::5117';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_18 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_18 = 'urn:ogc:def:crs:EPSG::5118';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_19 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_19 = 'urn:ogc:def:crs:EPSG::5119';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_20 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_20 = 'urn:ogc:def:crs:EPSG::5120';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_21 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_21 = 'urn:ogc:def:crs:EPSG::5121';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_22 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_22 = 'urn:ogc:def:crs:EPSG::5122';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_23 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_23 = 'urn:ogc:def:crs:EPSG::5123';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_24 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_24 = 'urn:ogc:def:crs:EPSG::5124';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_25 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_25 = 'urn:ogc:def:crs:EPSG::5125';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_26 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_26 = 'urn:ogc:def:crs:EPSG::5126';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_27 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_27 = 'urn:ogc:def:crs:EPSG::5127';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_28 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_28 = 'urn:ogc:def:crs:EPSG::5128';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_29 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_29 = 'urn:ogc:def:crs:EPSG::5129';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_30 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_30 = 'urn:ogc:def:crs:EPSG::5130';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_5 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_5 = 'urn:ogc:def:crs:EPSG::5105';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_6 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_6 = 'urn:ogc:def:crs:EPSG::5106';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_7 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_7 = 'urn:ogc:def:crs:EPSG::5107';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_8 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_8 = 'urn:ogc:def:crs:EPSG::5108';

    /**
     * @deprecated use EPSG_ETRS89_NOR_EUREF89_NTM_ZONE_9 instead
     */
    public const EPSG_ETRS89_NTM_ZONE_9 = 'urn:ogc:def:crs:EPSG::5109';

    /**
     * ETRS89 / PL-1992
     * Extent: Poland
     * See ETRS89-POL [ETRF2000-PL] / CS2000 zones 2000/15, 2000/18, 2000/21 and 2000/24 (codes 2176-79) for large
     * scale purposes.
     */
    public const EPSG_ETRS89_PL_1992 = 'urn:ogc:def:crs:EPSG::2180';

    /**
     * ETRS89-POL [PL-ETRF2000] / CS2000/15
     * Extent: Poland west of 16°30'E
     * See ETRF2000-PL / CS92 (code 2180) for smaller scale mapping.
     */
    public const EPSG_ETRS89_POL_PL_ETRF2000_CS2000_15 = 'urn:ogc:def:crs:EPSG::2176';

    /**
     * ETRS89-POL [PL-ETRF2000] / CS2000/18
     * Extent: Poland between 16°30'E and 19°30'E
     * See ETRF2000-PL / CS92 (code 2180) for smaller scale mapping.
     */
    public const EPSG_ETRS89_POL_PL_ETRF2000_CS2000_18 = 'urn:ogc:def:crs:EPSG::2177';

    /**
     * ETRS89-POL [PL-ETRF2000] / CS2000/21
     * Extent: Poland between 19°30'E and 22°30'E
     * See ETRF2000-PL / CS92 (code 2180) for smaller scale mapping.
     */
    public const EPSG_ETRS89_POL_PL_ETRF2000_CS2000_21 = 'urn:ogc:def:crs:EPSG::2178';

    /**
     * ETRS89-POL [PL-ETRF2000] / CS2000/24
     * Extent: Poland - east of 22°30'E
     * See ETRF2000-PL / CS92 (code 2180) for smaller scale mapping.
     */
    public const EPSG_ETRS89_POL_PL_ETRF2000_CS2000_24 = 'urn:ogc:def:crs:EPSG::2179';

    /**
     * @deprecated use EPSG_ETRS89_PRT_1995_PORTUGAL_TM06 instead
     */
    public const EPSG_ETRS89_PORTUGAL_TM06 = 'urn:ogc:def:crs:EPSG::3763';

    /**
     * ETRS89-PRT [1995] / Portugal TM06
     * Extent: Portugal - mainland - onshore.
     */
    public const EPSG_ETRS89_PRT_1995_PORTUGAL_TM06 = 'urn:ogc:def:crs:EPSG::3763';

    /**
     * ETRS89-SRB [STRS00] / UTM zone 34N
     * Extent: Serbia including Vojvodina
     * Between 2012 and 2017 the CS axes were sometimes labelled Y,X.
     */
    public const EPSG_ETRS89_SRB_STRS00_UTM_ZONE_34N = 'urn:ogc:def:crs:EPSG::8682';

    /**
     * ETRS89-SVN [D96] / Slovene National Grid
     * Extent: Slovenia
     * Replaces D48/GK (CRS code 3787).
     */
    public const EPSG_ETRS89_SVN_D96_SLOVENE_NATIONAL_GRID = 'urn:ogc:def:crs:EPSG::3794';

    /**
     * ETRS89-SVN [D96] / UTM zone 33N
     * Extent: Slovenia
     * May be taken as approximation for WGS 84 / UTM zone 33N for applications with 1m accuracy. D96/TM (CRS code
     * 3794) used for non-military purposes.
     */
    public const EPSG_ETRS89_SVN_D96_UTM_ZONE_33N = 'urn:ogc:def:crs:EPSG::8687';

    /**
     * ETRS89-SWE [SWEREF 99 12 00]
     * Extent: Sweden - communes west of approximately 12°45'E and south of approximately 60°N. See information
     * source for map
     * From 2003 replaces RT90 systems (CRS codes 3019-24). For medium and small scale applications see SWEREF 99 TM
     * (CRS code 3006).
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_12_00 = 'urn:ogc:def:crs:EPSG::3007';

    /**
     * ETRS89-SWE [SWEREF 99 13 30]
     * Extent: Sweden - communes between approximately 12°45'E and 14°15'E and south of approximately 62°10'N. See
     * information source for map
     * From 2003 replaces RT90 systems (CRS codes 3019-24). For medium and small scale applications see SWEREF 99 TM
     * (CRS code 3006).
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_13_30 = 'urn:ogc:def:crs:EPSG::3008';

    /**
     * ETRS89-SWE [SWEREF 99 14 15]
     * Extent: Sweden - communes west of approximately 15°E and between approximately 61°35'N and 64°25'N. See
     * information source for map
     * From 2003 replaces RT90 systems (CRS codes 3019-24). For medium and small scale applications see SWEREF 99 TM
     * (CRS code 3006).
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_14_15 = 'urn:ogc:def:crs:EPSG::3012';

    /**
     * ETRS89-SWE [SWEREF 99 15 00]
     * Extent: Sweden - communes between approximately 14°15'E and 15°45'E and south of approximately 61°30'N. See
     * information source for map
     * From 2003 replaces RT90 systems (CRS codes 3019-24). For medium and small scale applications see SWEREF 99 TM
     * (CRS code 3006).
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_15_00 = 'urn:ogc:def:crs:EPSG::3009';

    /**
     * ETRS89-SWE [SWEREF 99 15 45]
     * Extent: Sweden - communes between approximately 15°E and 16°30'E and between approximately 60°30'N and 65°N.
     * See information source for map
     * From 2003 replaces RT90 systems (CRS codes 3019-24). For medium and small scale applications see SWEREF 99 TM
     * (CRS code 3006).
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_15_45 = 'urn:ogc:def:crs:EPSG::3013';

    /**
     * ETRS89-SWE [SWEREF 99 16 30]
     * Extent: Sweden - communes between approximately 15°45'E and 17°15'E and south of approximately 62°20'N. See
     * information source for map
     * From 2003 replaces RT90 systems (CRS codes 3019-24). For medium and small scale applications see SWEREF 99 TM
     * (CRS code 3006).
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_16_30 = 'urn:ogc:def:crs:EPSG::3010';

    /**
     * ETRS89-SWE [SWEREF 99 17 15]
     * Extent: Sweden - communes between approximately 14°20'E and 18°50'E and between approximately 67°10'N and
     * 62°05'N. See information source for map
     * From 2003 replaces RT90 systems (CRS codes 3019-24). For medium and small scale applications see SWEREF 99 TM
     * (CRS code 3006).
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_17_15 = 'urn:ogc:def:crs:EPSG::3014';

    /**
     * ETRS89-SWE [SWEREF 99 18 00]
     * Extent: Sweden - communes east of approximately 17°15'E between approximately 60°40'N and 58°50'N. See
     * information source for map
     * From 2003 replaces RT90 systems (CRS codes 3019-24). For medium and small scale applications see SWEREF 99 TM
     * (CRS code 3006).
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_18_00 = 'urn:ogc:def:crs:EPSG::3011';

    /**
     * ETRS89-SWE [SWEREF 99 18 45]
     * Extent: Sweden - mainland communes between approximately 18°E and 19°30'E and between approximately 62°50'N
     * and 66°N. Also Gotland. See information source for map
     * From 2003 replaces RT90 systems (CRS codes 3019-24). For medium and small scale applications see SWEREF 99 TM
     * (CRS code 3006).
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_18_45 = 'urn:ogc:def:crs:EPSG::3015';

    /**
     * ETRS89-SWE [SWEREF 99 20 15]
     * Extent: Sweden - communes in Vaasterbotten east of approximately 19°30'E and (i) north of 63°30'N and (ii)
     * south of approximately 65°05'N. Also Norbotten west of approximately 23°20'E. See information source for map
     * From 2003 replaces RT90 systems (CRS codes 3019-24). For medium and small scale applications see SWEREF 99 TM
     * (CRS code 3006).
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_20_15 = 'urn:ogc:def:crs:EPSG::3016';

    /**
     * ETRS89-SWE [SWEREF 99 21 45]
     * Extent: Sweden - communes in Norbotten east of approximately 19°30'E and south of approximately 65°50'N. See
     * information source for map
     * From 2003 replaces RT90 systems (CRS codes 3019-24). For medium and small scale applications see SWEREF 99 TM
     * (CRS code 3006).
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_21_45 = 'urn:ogc:def:crs:EPSG::3017';

    /**
     * ETRS89-SWE [SWEREF 99 23 15]
     * Extent: Sweden - communes east of approximately 21°50'E. See information source for map
     * From 2003 replaces RT90 systems (CRS codes 3019-24). For medium and small scale applications see SWEREF 99 TM
     * (CRS code 3006).
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_23_15 = 'urn:ogc:def:crs:EPSG::3018';

    /**
     * ETRS89-SWE [SWEREF 99] / RT90 0 gon emulation
     * Extent: Sweden - communes between approximately 16°55'E and 19°10'E; Gotland. See information source for map
     * Approximates RT90 0 gon (CRS code 3022) to an accuracy of 0.2m.
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_RT90_0_GON_EMULATION = 'urn:ogc:def:crs:EPSG::3848';

    /**
     * ETRS89-SWE [SWEREF 99] / RT90 2.5 gon O emulation
     * Extent: Sweden - communes between approximately 19°10'E and 21°25'E. See information source for map
     * Approximates RT90 2.5 gon O (CRS code 3023) to an accuracy of 0.2m.
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_RT90_2_5_GON_O_EMULATION = 'urn:ogc:def:crs:EPSG::3849';

    /**
     * ETRS89-SWE [SWEREF 99] / RT90 2.5 gon V emulation
     * Extent: Sweden - communes between approximately 14°40'E and 16°55'E. See information source for map
     * Approximates RT90 2.5 gon V (CRS code 3021) to an accuracy of 0.2m.
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_RT90_2_5_GON_V_EMULATION = 'urn:ogc:def:crs:EPSG::3847';

    /**
     * ETRS89-SWE [SWEREF 99] / RT90 5 gon O emulation
     * Extent: Sweden - east of approximately 21°26'E. See information source for map
     * Approximates RT90 5 gon O (CRS code 3024) to an accuracy of 0.2m.
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_RT90_5_GON_O_EMULATION = 'urn:ogc:def:crs:EPSG::3850';

    /**
     * ETRS89-SWE [SWEREF 99] / RT90 5 gon V emulation
     * Extent: Sweden - communes between approximately 12°26'E and 14°40'E. See information source for map
     * Approximates RT90 5 gon V (CRS code 3020) to an accuracy of 0.2m.
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_RT90_5_GON_V_EMULATION = 'urn:ogc:def:crs:EPSG::3846';

    /**
     * ETRS89-SWE [SWEREF 99] / RT90 7.5 gon V emulation
     * Extent: Sweden - communes west of approximately 12°26'E. See information source for map
     * Approximates RT90 7.5 gon V (CRS code 3019) to an accuracy of 0.2m.
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_RT90_7_5_GON_V_EMULATION = 'urn:ogc:def:crs:EPSG::3845';

    /**
     * ETRS89-SWE [SWEREF 99 TM]
     * Extent: Sweden
     * From 2003 replaces RT90 2.5 gon V (CRS code 3021). For large scale applications see CRS codes 3007-18.
     */
    public const EPSG_ETRS89_SWE_SWEREF_99_TM = 'urn:ogc:def:crs:EPSG::3006';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_TM35FIN_E_N instead
     */
    public const EPSG_ETRS89_TM35FIN_E_N = 'urn:ogc:def:crs:EPSG::3067';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_TM35FIN_N_E instead
     */
    public const EPSG_ETRS89_TM35FIN_N_E = 'urn:ogc:def:crs:EPSG::5048';

    /**
     * ETRS89 / TM 30 NE
     * Extent: Romania - offshore.
     */
    public const EPSG_ETRS89_TM_30_NE = 'urn:ogc:def:crs:EPSG::2213';

    /**
     * ETRS89 / TM Baltic93
     * Extent: Estonia, Latvia and Lithuania
     * Used as a common CRS for the Baltic states and for medium and small scale mapping since 1993. For large scale
     * applications see CRS codes 3300 and 3301 (Estonia), 3059 and 10306 (Latvia), and 2600 (Lituania).
     */
    public const EPSG_ETRS89_TM_BALTIC93 = 'urn:ogc:def:crs:EPSG::25884';

    /**
     * ETRS89 / UTM zone 28N
     * Extent: Europe between 18°W and 12°W: Faroe Islands - offshore; Ireland - offshore; Jan Mayen - offshore;
     * Portugal - offshore mainland; Spain - offshore mainland; United Kingdom (UKCS) - offshore
     * See ETRS89 / UTM zone 28N (N-E) (CRS code 3040) for alternative CRS with north-east axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_28N = 'urn:ogc:def:crs:EPSG::25828';

    /**
     * ETRS89 / UTM zone 28N (N-E)
     * Extent: Europe between 18°W and 12°W: Faroe Islands - offshore; Ireland - offshore; Jan Mayen - offshore;
     * Portugal - offshore mainland; Spain - offshore mainland; United Kingdom (UKCS) - offshore
     * ETRS89-LCC (CRS code 3034) used for conformal mapping at 1:500,000 and smaller scales. ETRS89-LAEA (CRS code
     * 3035) used for statistical applications at all scales. See ETRS89 / UTM zone 28N (CRS code 25828) for CRS with
     * preferred east-north axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_28N_N_E = 'urn:ogc:def:crs:EPSG::3040';

    /**
     * ETRS89 / UTM zone 29N
     * Extent: Europe between 12°W and 6°W: Faroe Islands - offshore; Ireland - offshore; Jan Mayen; Portugal -
     * mainland; Spain - mainland; United Kingdom - UKCS offshore, Europe between 12°W and 6°W and approximately
     * 34°50'N to 74°10'N
     * See ETRS89 / UTM zone 29N (N-E) (CRS code 3041) for alternative CRS with north-east axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_29N = 'urn:ogc:def:crs:EPSG::25829';

    /**
     * ETRS89 / UTM zone 29N (N-E)
     * Extent: Europe between 12°W and 6°W and approximately 34°50'N to 74°10'N: Faroe Islands - offshore; Ireland
     * - offshore; Jan Mayen; Portugal - mainland; Spain - mainland; United Kingdom - UKCS offshore
     * ETRS89-LCC (CRS code 3034) used for conformal mapping at 1:500,000 and smaller scales. ETRS89-LAEA (CRS code
     * 3035) used for statistical applications at all scales. See ETRS89 / UTM zone 29N (CRS code 25829) for CRS with
     * preferred east-north axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_29N_N_E = 'urn:ogc:def:crs:EPSG::3041';

    /**
     * ETRS89 / UTM zone 30N
     * Extent: Europe between 6°W and 0°W: Faroe Islands offshore; Ireland - offshore; Jan Mayen - offshore; Norway
     * including Svalbard - offshore; Spain - mainland, Europe between 6°W and 0°W and approximately 35°15'N to
     * 80°30'N
     * See ETRS89 / UTM zone 30N (N-E) (CRS code 3042) for alternative CRS with north-east axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_30N = 'urn:ogc:def:crs:EPSG::25830';

    /**
     * ETRS89 / UTM zone 30N (N-E)
     * Extent: Europe between 6°W and 0°W and approximately 35°15'N to 80°30'N: Faroe Islands - offshore; Ireland -
     * offshore; Jan Mayen - offshore; Norway including Svalbard - offshore; Spain - mainland
     * ETRS89-LCC (CRS code 3034) used for conformal mapping at 1:500,000 and smaller scales. ETRS89-LAEA (CRS code
     * 3035) used for statistical applications at all scales. See ETRS89 / UTM zone 30N (CRS code 25830) for CRS with
     * preferred east-north axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_30N_N_E = 'urn:ogc:def:crs:EPSG::3042';

    /**
     * ETRS89 / UTM zone 31N
     * Extent: Europe between 0°E and 6°E: Andorra; Denmark - offshore; Germany - offshore; Jan Mayen - offshore;
     * Norway including Svalbard; Spain - mainland and Balearic islands, Europe between 0°E and 6°E and approximately
     * 37°N to 82°27'N
     * See ETRS89 / UTM zone 31N (N-E) (CRS code 3043) for alternative CRS with north-east axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_31N = 'urn:ogc:def:crs:EPSG::25831';

    /**
     * ETRS89 / UTM zone 31N (N-E)
     * Extent: Europe between 0°E and 6°E and approximately 37°N to 82°27'N: Andorra; Denmark - offshore; Germany -
     * offshore; Jan Mayen - offshore; Norway including Svalbard; Spain - mainland and Balearic islands
     * ETRS89-LCC (CRS code 3034) used for conformal mapping at 1:500,000 and smaller scales. ETRS89-LAEA (CRS code
     * 3035) used for statistical applications at all scales. See ETRS89 / UTM zone 31N (CRS code 25831) for CRS with
     * preferred east-north axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_31N_N_E = 'urn:ogc:def:crs:EPSG::3043';

    /**
     * ETRS89 / UTM zone 31N (N-zE)
     * Extent: Germany west of 6°E
     * Variant used in Germany of ETRS89 / UTM zone 31N (code 25831) in which axis order is reversed and easting has
     * zone prefix. Does not distinguish between different realizations of ETRS89. For cadastre and engineering survey
     * use DREF91/2016 CRS code 10286.
     */
    public const EPSG_ETRS89_UTM_ZONE_31N_N_ZE = 'urn:ogc:def:crs:EPSG::5651';

    /**
     * ETRS89 / UTM zone 31N (zE-N)
     * Extent: Germany west of 6°E
     * Variant used in Germany of ETRS89 / UTM zone 31N (CRS code 25831) in which easting has zone prefix. Does not
     * distinguish between different realizations of ETRS89. For cadastre and engineering survey use ETRS89/DREF91/2016
     * (CRS code 10287).
     */
    public const EPSG_ETRS89_UTM_ZONE_31N_ZE_N = 'urn:ogc:def:crs:EPSG::5649';

    /**
     * ETRS89 / UTM zone 32N
     * Extent: Europe between 6°E and 12°E: Austria; Denmark; Germany; Italy; Norway including Svalbard; Spain -
     * offshore, Europe between 6°E and 12°E and approximately 36°30'N to 84°N
     * See ETRS89 / UTM zone 32N (N-E) (CRS code 3044) for alternative CRS with north-east axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_32N = 'urn:ogc:def:crs:EPSG::25832';

    /**
     * ETRS89 / UTM zone 32N (N-E)
     * Extent: Europe between 6°E and 12°E and approximately 36°30'N to 84°N: Austria; Denmark; Germany; Italy;
     * Norway including Svalbard; Spain - offshore
     * ETRS89-LCC (CRS code 3034) used for conformal mapping at 1:500,000 and smaller scales. ETRS89-LAEA (CRS code
     * 3035) used for statistical applications at all scales. See ETRS89 / UTM zone 32N (CRS code 25832) for CRS with
     * preferred east-north axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_32N_N_E = 'urn:ogc:def:crs:EPSG::3044';

    /**
     * ETRS89 / UTM zone 32N (N-zE)
     * Extent: Germany between 6°E and 12°E - Baden-Wurtemberg, Bayern, Bremen, Hamburg, Hessen,
     * Mecklenburg-Vorpommern, Niedersachsen, Nordrhein-Westfalen, Rheinland-Pfalz, Saarland, Sachsen, Sachsen-Anhalt,
     * Schleswig-Holstein, Thuringen
     * Variant used in Germany of ETRS89 / UTM zone 32N (code 25832) in which axis order is reversed and easting has
     * zone prefix. Does not distinguish between different realizations of ETRS89. For cadastre and engineering survey
     * use DREF91/2016 CRS code 10288.
     */
    public const EPSG_ETRS89_UTM_ZONE_32N_N_ZE = 'urn:ogc:def:crs:EPSG::5652';

    /**
     * ETRS89 / UTM zone 32N (zE-N)
     * Extent: Germany between 6°E and 12°E - Baden-Wurtemberg, Bayern, Bremen, Hamburg, Hessen,
     * Mecklenburg-Vorpommern, Niedersachsen, Nordrhein-Westfalen, Rheinland-Pfalz, Saarland, Sachsen, Sachsen-Anhalt,
     * Schleswig-Holstein, Thuringen
     * Variant used in Germany of ETRS89 / UTM zone 32N (CRS code 25832) in which easting has zone prefix. Does not
     * distinguish between different realizations of ETRS89. For cadastre and engineering survey use ETRS89/DREF91/2016
     * (CRS code 10289).
     */
    public const EPSG_ETRS89_UTM_ZONE_32N_ZE_N = 'urn:ogc:def:crs:EPSG::4647';

    /**
     * ETRS89 / UTM zone 33N
     * Extent: Europe between 12°E and 18°E: Austria; Croatia; Denmark - offshore and offshore; Germany; Italy;
     * Norway including Svalbard, Europe between 12°E and 18°E and approximately 34°30'N to 84°N
     * See ETRS89 / UTM zone 33N (N-E) (CRS code 3045) for alternative CRS with north-east axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_33N = 'urn:ogc:def:crs:EPSG::25833';

    /**
     * ETRS89 / UTM zone 33N (N-E)
     * Extent: Europe between 12°E and 18°E and approximately 34°30'N to 84°N.: Austria; Croatia; Denmark -
     * offshore and offshore; Germany; Italy; Norway including Svalbard
     * ETRS89-LCC (CRS code 3034) used for conformal mapping at 1:500,000 and smaller scales. ETRS89-LAEA (CRS code
     * 3035) used for statistical applications at all scales. See ETRS89 / UTM zone 33N (CRS code 25833) for CRS with
     * preferred east-north axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_33N_N_E = 'urn:ogc:def:crs:EPSG::3045';

    /**
     * ETRS89 / UTM zone 33N (N-zE)
     * Extent: Germany east of 12°E, together with that part of Brandenburg state west of 12°E - Bayern, Berlin,
     * Brandenburg (all state), Mecklenburg-Vorpommern, Sachsen, Sachsen-Anhalt, Thuringen
     * Variant used in Germany of ETRS89 / UTM zone 33N (code 25833) in which axis order is reversed and easting has
     * zone prefix. Does not distinguish between different realizations of ETRS89. For cadastre and engineering survey
     * use DREF91/2016 CRS code 10290.
     */
    public const EPSG_ETRS89_UTM_ZONE_33N_N_ZE = 'urn:ogc:def:crs:EPSG::5653';

    /**
     * ETRS89 / UTM zone 33N (zE-N)
     * Extent: Germany east of 12°E, together with that part of Brandenburg state west of 12°E - Bayern, Berlin,
     * Brandenburg (all state), Mecklenburg-Vorpommern, Sachsen, Sachsen-Anhalt, Thuringen
     * Variant used in Germany of ETRS89 / UTM zone 33N (CRS code 25833) in which easting has zone prefix. Does not
     * distinguish between different realizations of ETRS89. For cadastre and engineering survey use ETRS89/DREF91/2016
     * (CRS code 10291).
     */
    public const EPSG_ETRS89_UTM_ZONE_33N_ZE_N = 'urn:ogc:def:crs:EPSG::5650';

    /**
     * ETRS89 / UTM zone 34N
     * Extent: Europe between 18°E and 24°E: Bulgaria; Croatia; Italy; Norway including Svalbard, Europe between
     * 18°E and 24°E and approximately 33°36'N to 84°N
     * See ETRS89 / UTM zone 34N (N-E) (CRS code 3046) for alternative CRS with north-east axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_34N = 'urn:ogc:def:crs:EPSG::25834';

    /**
     * ETRS89 / UTM zone 34N (N-E)
     * Extent: Europe between 18°E and 24°E and approximately 33°36'N to 84°N: Bulgaria; Croatia; Italy; Norway
     * including Svalbard
     * ETRS89-LCC (CRS code 3034) used for conformal mapping at 1:500,000 and smaller scales. ETRS89-LAEA (CRS code
     * 3035) used for statistical applications at all scales. See ETRS89 / UTM zone 34N (CRS code 25834) for CRS with
     * preferred east-north axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_34N_N_E = 'urn:ogc:def:crs:EPSG::3046';

    /**
     * ETRS89 / UTM zone 35N
     * Extent: Europe between 24°E and 30°E: Bulgaria; Norway including Svalbard, Europe between 24°E and 30°E and
     * approximately 33°15'N to 84°N
     * See ETRS89 / UTM zone 35N (N-E) (CRS code 3047) for alternative CRS with north-east axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_35N = 'urn:ogc:def:crs:EPSG::25835';

    /**
     * ETRS89 / UTM zone 35N (N-E)
     * Extent: Europe between 24°E and 30°E and approximately 33°15'N to 84°N: Bulgaria; Norway including Svalbard
     * ETRS89-LCC (CRS code 3034) used for conformal mapping at 1:500,000 and smaller scales. ETRS89-LAEA (CRS code
     * 3035) used for statistical applications at all scales. See ETRS89 / UTM zone 35N (CRS code 25835) for CRS with
     * preferred east-north axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_35N_N_E = 'urn:ogc:def:crs:EPSG::3047';

    /**
     * ETRS89 / UTM zone 36N
     * Extent: Europe between 30°E and 36°E: Bulgaria - offshore; Norway including Svalbard, Europe between 30°E and
     * 36°E and approximately 33°55'N to 84°N
     * See ETRS89 / UTM zone 36N (N-E) (CRS code 3048) for alternative CRS with north-east axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_36N = 'urn:ogc:def:crs:EPSG::25836';

    /**
     * ETRS89 / UTM zone 36N (N-E)
     * Extent: Europe between 30°E and 36°E and approximately 33°55'N to 84°N: Bulgaria - offshore; Norway
     * including Svalbard
     * ETRS89-LCC (CRS code 3034) used for conformal mapping at 1:500,000 and smaller scales. ETRS89-LAEA (CRS code
     * 3035) used for statistical applications at all scales. See ETRS89 / UTM zone 36N (CRS code 25836) for CRS with
     * preferred east-north axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_36N_N_E = 'urn:ogc:def:crs:EPSG::3048';

    /**
     * ETRS89 / UTM zone 37N
     * Extent: Europe between 36°E and 42°E: Norway including Svalbard - offshore
     * See ETRS89 / UTM zone 37N (N-E) (CRS code 3049) for alternative CRS with north-east axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_37N = 'urn:ogc:def:crs:EPSG::25837';

    /**
     * ETRS89 / UTM zone 37N (N-E)
     * Extent: Europe between 36°E and 42°E: Norway including Svalbard - offshore
     * ETRS89-LCC (CRS code 3034) used for conformal mapping at 1:500,000 and smaller scales. ETRS89-LAEA (CRS code
     * 3035) used for statistical applications at all scales. See ETRS89 / UTM zone 37N (CRS code 25837) for CRS with
     * preferred east-north axis order.
     */
    public const EPSG_ETRS89_UTM_ZONE_37N_N_E = 'urn:ogc:def:crs:EPSG::3049';

    /**
     * ETRS89-XKX [KOSOVAREF01] / Balkans zone 7
     * Extent: Kosovo
     * Replaces MGI 1901 / Balkans zone 7 (CRS code 6316) in Kosovo. To differentiate old from new, coordinates in
     * KOSOVAREF01 / Balkans zone 7 may be abbreviated as EK, NK where K is subscripted.
     */
    public const EPSG_ETRS89_XKX_KOSOVAREF01_BALKANS_ZONE_7 = 'urn:ogc:def:crs:EPSG::9141';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK19FIN instead
     */
    public const EPSG_EUREF_FIN_ETRS_GK19FIN = 'urn:ogc:def:crs:EPSG::3126';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK20FIN instead
     */
    public const EPSG_EUREF_FIN_ETRS_GK20FIN = 'urn:ogc:def:crs:EPSG::3127';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK21FIN instead
     */
    public const EPSG_EUREF_FIN_ETRS_GK21FIN = 'urn:ogc:def:crs:EPSG::3128';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK22FIN instead
     */
    public const EPSG_EUREF_FIN_ETRS_GK22FIN = 'urn:ogc:def:crs:EPSG::3129';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK23FIN instead
     */
    public const EPSG_EUREF_FIN_ETRS_GK23FIN = 'urn:ogc:def:crs:EPSG::3130';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK24FIN instead
     */
    public const EPSG_EUREF_FIN_ETRS_GK24FIN = 'urn:ogc:def:crs:EPSG::3131';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK25FIN instead
     */
    public const EPSG_EUREF_FIN_ETRS_GK25FIN = 'urn:ogc:def:crs:EPSG::3132';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK26FIN instead
     */
    public const EPSG_EUREF_FIN_ETRS_GK26FIN = 'urn:ogc:def:crs:EPSG::3133';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK27FIN instead
     */
    public const EPSG_EUREF_FIN_ETRS_GK27FIN = 'urn:ogc:def:crs:EPSG::3134';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK28FIN instead
     */
    public const EPSG_EUREF_FIN_ETRS_GK28FIN = 'urn:ogc:def:crs:EPSG::3135';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK29FIN instead
     */
    public const EPSG_EUREF_FIN_ETRS_GK29FIN = 'urn:ogc:def:crs:EPSG::3136';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK30FIN instead
     */
    public const EPSG_EUREF_FIN_ETRS_GK30FIN = 'urn:ogc:def:crs:EPSG::3137';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_ETRS_GK31FIN instead
     */
    public const EPSG_EUREF_FIN_ETRS_GK31FIN = 'urn:ogc:def:crs:EPSG::3138';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK19FIN instead
     */
    public const EPSG_EUREF_FIN_GK19FIN = 'urn:ogc:def:crs:EPSG::3873';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK20FIN instead
     */
    public const EPSG_EUREF_FIN_GK20FIN = 'urn:ogc:def:crs:EPSG::3874';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK21FIN instead
     */
    public const EPSG_EUREF_FIN_GK21FIN = 'urn:ogc:def:crs:EPSG::3875';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK22FIN instead
     */
    public const EPSG_EUREF_FIN_GK22FIN = 'urn:ogc:def:crs:EPSG::3876';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK23FIN instead
     */
    public const EPSG_EUREF_FIN_GK23FIN = 'urn:ogc:def:crs:EPSG::3877';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK24FIN instead
     */
    public const EPSG_EUREF_FIN_GK24FIN = 'urn:ogc:def:crs:EPSG::3878';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK25FIN instead
     */
    public const EPSG_EUREF_FIN_GK25FIN = 'urn:ogc:def:crs:EPSG::3879';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK26FIN instead
     */
    public const EPSG_EUREF_FIN_GK26FIN = 'urn:ogc:def:crs:EPSG::3880';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK27FIN instead
     */
    public const EPSG_EUREF_FIN_GK27FIN = 'urn:ogc:def:crs:EPSG::3881';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK28FIN instead
     */
    public const EPSG_EUREF_FIN_GK28FIN = 'urn:ogc:def:crs:EPSG::3882';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK29FIN instead
     */
    public const EPSG_EUREF_FIN_GK29FIN = 'urn:ogc:def:crs:EPSG::3883';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK30FIN instead
     */
    public const EPSG_EUREF_FIN_GK30FIN = 'urn:ogc:def:crs:EPSG::3884';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_GK31FIN instead
     */
    public const EPSG_EUREF_FIN_GK31FIN = 'urn:ogc:def:crs:EPSG::3885';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_TM35FIN_E_N instead
     */
    public const EPSG_EUREF_FIN_TM35FIN_E_N = 'urn:ogc:def:crs:EPSG::3067';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_TM35FIN_N_E instead
     */
    public const EPSG_EUREF_FIN_TM35FIN_N_E = 'urn:ogc:def:crs:EPSG::5048';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_UTM_ZONE_34N instead
     */
    public const EPSG_EUREF_FIN_UTM_ZONE_34N = 'urn:ogc:def:crs:EPSG::10699';

    /**
     * @deprecated use EPSG_ETRS89_FIN_EUREF_FIN_UTM_ZONE_36N instead
     */
    public const EPSG_EUREF_FIN_UTM_ZONE_36N = 'urn:ogc:def:crs:EPSG::10702';

    /**
     * EWR2 Grid
     * Extent: UK - on or related to East West Rail (Phase 2) routes from Oxford to Bicester, Bletchley and Bedford,
     * and from Claydon Junction to Aylesbury and Princes Risborough
     * The CRS's definition through transformation ETRS89-GBR [OSNet v2009] to EWR2-IRF (1) (code 9764) and map
     * projection EWR2-TM (code 9765) emulates the EWR2 Snake projection applied to ETRS89 as realized through OSNet
     * v2009. In 2024 the EWR2 Grid (ETRS89 / EWR2 SnakeGrid) was extended eastwards as the EWR3 Grid (ETRS89 / EWR3
     * SnakeGrid) (CRS code 10851). To the west of Bedford the EWR2 Grid is an exact subset of the EWR3 Grid; over this
     * extent the EWR3 Grid replaces the EWR2 Grid.
     */
    public const EPSG_EWR2_GRID = 'urn:ogc:def:crs:EPSG::9766';

    /**
     * EWR3 Grid
     * Extent: UK - on or related to the East West Rail (Phases 2 and 3) route from Oxford to Cambridge via Bicester,
     * Bletchley and Bedford, including the route from Claydon Junction to Aylesbury and Princes Risborough
     * The CRS's definition through transformation ETRS89-GBR [OSNet v2009] to EWR3-IRF (1) (code 10850 and map
     * projection EWR3-TM (code 9765) emulates the EWR3 Snake projection applied to ETRS89 as realized through OSNet
     * v2009. The EWR3 Grid (ETRS89 / EWR3 SnakeGrid) is an extension to the EWR2 Grid (ETRS89 / EWR2 SnakeGrid); west
     * of Bedford the two grids are identical.
     */
    public const EPSG_EWR3_GRID = 'urn:ogc:def:crs:EPSG::10851';

    /**
     * Fahud / UTM zone 39N
     * Extent: Oman - onshore west of 54°E
     * Since 1993 replaced by PSD93 / UTM zone 39N projCRS (code 3439). Maximum differences to Fahud adjustment are 20
     * metres.
     */
    public const EPSG_FAHUD_UTM_ZONE_39N = 'urn:ogc:def:crs:EPSG::23239';

    /**
     * Fahud / UTM zone 40N
     * Extent: Oman - mainland onshore east of 54°E
     * Since 1993 replaced by PSD93 / UTM zone 40N projCRS (code 3440). Maximum differences to Fahud adjustment are 20
     * metres.
     */
    public const EPSG_FAHUD_UTM_ZONE_40N = 'urn:ogc:def:crs:EPSG::23240';

    /**
     * Fatu Iva 72 / UTM zone 7S
     * Extent: French Polynesia - Marquesas Islands - Fatu Hiva
     * Replaced by RGPF / UTM zone 7S, CRS code 3298.
     */
    public const EPSG_FATU_IVA_72_UTM_ZONE_7S = 'urn:ogc:def:crs:EPSG::3303';

    /**
     * FD54 / Faroe Lambert
     * Extent: Faroe Islands - onshore
     * Historically also found with coordinate system axis abbreviations N/E (CS code 4501); second axis has
     * abbreviation E but is positive to the west. Replaced by fk89 (CRS code 3173).
     */
    public const EPSG_FD54_FAROE_LAMBERT = 'urn:ogc:def:crs:EPSG::3144';

    /**
     * FD54 / UTM zone 29N
     * Extent: Faroe Islands - onshore
     * Replaced by ED50 / UTM zone 29N in late 1970's.
     */
    public const EPSG_FD54_UTM_ZONE_29N = 'urn:ogc:def:crs:EPSG::3374';

    /**
     * FD58 / Iraq zone
     * Extent: Iran - Arwaz area and onshore Gulf coast west of 54°E, Lavan Island, offshore Balal field and South
     * Pars blocks 2 and 3.
     */
    public const EPSG_FD58_IRAQ_ZONE = 'urn:ogc:def:crs:EPSG::3200';

    /**
     * FEH2010 / Fehmarnbelt TM
     * Extent: Fehmarnbelt area of Denmark and Germany.
     */
    public const EPSG_FEH2010_FEHMARNBELT_TM = 'urn:ogc:def:crs:EPSG::5596';

    /**
     * Fiji 1956 / UTM zone 1S
     * Extent: Fiji - onshore east of 180° - Vanua Levu, Taveuni
     * For topographic mapping, replaces Viti Levu / Viti Levu Grid (CRS code 3139) and Vanua Levu / Vanua Levu Grid
     * (CRS code 3140). Replaced by Fiji 1986 / Fiji Map Grid (CRS code 3460).
     */
    public const EPSG_FIJI_1956_UTM_ZONE_1S = 'urn:ogc:def:crs:EPSG::3142';

    /**
     * Fiji 1956 / UTM zone 60S
     * Extent: Fiji - onshore west of 180° - Vanua Levu, Taveuni, Viti Levu and and immediately adjacent smaller
     * islands of Yasawa and Kandavu groups
     * For topographic mapping, replaces Vanua Levu / Vanua Levu Grid (CRS code 3140). Replaced by Fiji 1986 / Fiji Map
     * Grid (CRS code 3460).
     */
    public const EPSG_FIJI_1956_UTM_ZONE_60S = 'urn:ogc:def:crs:EPSG::3141';

    /**
     * Fiji 1986 / Fiji Map Grid
     * Extent: Fiji - onshore. Includes Viti Levu, Vanua Levu, Taveuni, the Yasawa Group, the Kadavu Group, the Lau
     * Islands and Rotuma Islands
     * Replaces Viti Levu 1912 / Viti Levu Grid, Vanua Levu 1915 / Vanua Levu Grid, Fiji 1956 / UTM zone 60S and Fiji
     * 1956 / UTM zone 1S (CRS codes 3139-42).
     */
    public const EPSG_FIJI_1986_FIJI_MAP_GRID = 'urn:ogc:def:crs:EPSG::3460';

    /**
     * Fk89 / Faroe Lambert FK89
     * Extent: Faroe Islands - onshore
     * Replaces FD54 / Faroe Lambert (fk54) (CRS code 3144) for cadastral survey.
     */
    public const EPSG_FK89_FAROE_LAMBERT_FK89 = 'urn:ogc:def:crs:EPSG::3173';

    /**
     * FNL22 Grid
     * Extent: UK - on or related to the rail route from Inverness to Thurso and Wick
     * Defined through transformation ETRS89-GBR [OSNet v2009] to FNL22-IRF (1) (code 9975) and map projection FNL22-TM
     * (code 9976). Emulates the FNL22 Snake projection applied to ETRS89 as realized through OSNet v2009.
     */
    public const EPSG_FNL22_GRID = 'urn:ogc:def:crs:EPSG::9977';

    /**
     * Fort Marigot / UTM zone 20N
     * Extent: Guadeloupe - onshore - St Martin and St Barthélemy islands
     * Replaced by RRAF 1991 / UTM zone 20N (CRS code 4559).
     */
    public const EPSG_FORT_MARIGOT_UTM_ZONE_20N = 'urn:ogc:def:crs:EPSG::2969';

    /**
     * Garoua / UTM zone 33N
     * Extent: Cameroon - Garoua area.
     */
    public const EPSG_GAROUA_UTM_ZONE_33N = 'urn:ogc:def:crs:EPSG::2312';

    /**
     * GBK19 Grid
     * Extent: UK - on or related to the rail route from Glasgow to Kilmarnock via Barrhead and the branch to East
     * Kilbride
     * The CRS's definition through transformation ETRS89-GBR [OSNet v2009] to GBK19-IRF (1) (code 9454) and map
     * projection GBK19-TM (code 9455) emulates the GBK19 Snake projection applied to ETRS89 as realized through OSNet
     * v2009.
     */
    public const EPSG_GBK19_GRID = 'urn:ogc:def:crs:EPSG::9456';

    /**
     * GDA2020 / ALB2020
     * Extent: Australia - Western Australia - Albany area onshore below 190m AHD
     * Replaces GDA94 / ALB94 (CRS code 10448).
     */
    public const EPSG_GDA2020_ALB2020 = 'urn:ogc:def:crs:EPSG::8013';

    /**
     * GDA2020 / Australian Albers
     * Extent: Australia - Australian Capital Territory; New South Wales; Northern Territory; Queensland; South
     * Australia; Tasmania; Western Australia; Victoria.
     */
    public const EPSG_GDA2020_AUSTRALIAN_ALBERS = 'urn:ogc:def:crs:EPSG::9473';

    /**
     * GDA2020 / BCG2020
     * Extent: Australia - Western Australia - Busselton area onshore below 250m AHD
     * Replaces GDA94 / BCG94 (CRS code 10451).
     */
    public const EPSG_GDA2020_BCG2020 = 'urn:ogc:def:crs:EPSG::8016';

    /**
     * GDA2020 / BCSG2020
     * Extent: Australia - Brisbane and surrounding area. Also applicable in other local authorities in south-east
     * Queensland (Gold Coast, Logan, Ipswich, Scenic Rim, Redland, Moreton Bay, Sunshine Coast, Noosa, eastern part of
     * Gympie, eastern part of Fraser Coast) and north-east New South Wales (Tweed, Byron, Lismore, Kyogle, Ballina and
     * Richmond Valley)
     * Adopted 2022-07-01, replacing GDA94 / BCSG02 (CRS code 3113).
     */
    public const EPSG_GDA2020_BCSG2020 = 'urn:ogc:def:crs:EPSG::20047';

    /**
     * GDA2020 / BIO2020
     * Extent: Australia - Western Australia - Barrow Island and Onslow area onshore
     * Replaces GDA94 / BIO94 (CRS code 10449).
     */
    public const EPSG_GDA2020_BIO2020 = 'urn:ogc:def:crs:EPSG::8014';

    /**
     * GDA2020 / BRO2020
     * Extent: Australia - Western Australia - Broome area onshore below 130m AHD
     * Replaces GDA94 / BRO94 (CRS code 10450).
     */
    public const EPSG_GDA2020_BRO2020 = 'urn:ogc:def:crs:EPSG::8015';

    /**
     * GDA2020 / CARN2020
     * Extent: Australia - Western Australia - Carnarvon area onshore
     * Replaces GDA94 / CARN94 (CRS code 10452).
     */
    public const EPSG_GDA2020_CARN2020 = 'urn:ogc:def:crs:EPSG::8017';

    /**
     * GDA2020 / CIG2020
     * Extent: Christmas Island - onshore
     * Replaces GDA94 / CIG94 (CRS code 6721). Usage restricted to areas below 290m above sea level.
     */
    public const EPSG_GDA2020_CIG2020 = 'urn:ogc:def:crs:EPSG::8018';

    /**
     * GDA2020 / CKIG2020
     * Extent: Cocos (Keeling) Islands - onshore
     * Replaces GDA94 / CKIG94 (CRS code 6723).
     */
    public const EPSG_GDA2020_CKIG2020 = 'urn:ogc:def:crs:EPSG::8019';

    /**
     * GDA2020 / COL2020
     * Extent: Australia - Western Australia - Collie area between 50m and 310m AHD
     * Replaces GDA94 / COL94 (CRS code 10453).
     */
    public const EPSG_GDA2020_COL2020 = 'urn:ogc:def:crs:EPSG::8020';

    /**
     * GDA2020 / ESP2020
     * Extent: Australia - Western Australia - Esperance area onshore
     * Replaces GDA94 / ESP94 (CRS code 10454).
     */
    public const EPSG_GDA2020_ESP2020 = 'urn:ogc:def:crs:EPSG::8021';

    /**
     * GDA2020 / EXM2020
     * Extent: Australia - Western Australia - Exmouth area onshore below 160m AHD
     * Replaces GDA94 / EXM94 (CRS code 10455).
     */
    public const EPSG_GDA2020_EXM2020 = 'urn:ogc:def:crs:EPSG::8022';

    /**
     * GDA2020 / GA LCC
     * Extent: Australia - Australian Capital Territory; New South Wales; Northern Territory; Queensland; South
     * Australia; Tasmania; Western Australia; Victoria.
     */
    public const EPSG_GDA2020_GA_LCC = 'urn:ogc:def:crs:EPSG::7845';

    /**
     * GDA2020 / GCG2020
     * Extent: Australia - Western Australia - Geraldton area onshore below 195m AHD
     * Replaces GDA94 / GCG94 (CRS code 10456).
     */
    public const EPSG_GDA2020_GCG2020 = 'urn:ogc:def:crs:EPSG::8023';

    /**
     * GDA2020 / GOLD2020
     * Extent: Australia - Western Australia - Kalgoorlie area
     * Replaces GDA94 / GOLD94 (CRS code 10457).
     */
    public const EPSG_GDA2020_GOLD2020 = 'urn:ogc:def:crs:EPSG::8024';

    /**
     * GDA2020 / JCG2020
     * Extent: Australia - Western Australia - Jurien Bay area onshore below 200m AHD
     * Replaces GDA94 / JCG94 (CRS code 10458).
     */
    public const EPSG_GDA2020_JCG2020 = 'urn:ogc:def:crs:EPSG::8025';

    /**
     * GDA2020 / KALB2020
     * Extent: Australia - Western Australia - Kalbarri area onshore
     * Replaces GDA94 / KALB94 (CRS code 10459).
     */
    public const EPSG_GDA2020_KALB2020 = 'urn:ogc:def:crs:EPSG::8026';

    /**
     * GDA2020 / KAR2020
     * Extent: Australia - Western Australia - Karratha area onshore
     * Replaces GDA94 / KAR94 (CRS code 10460).
     */
    public const EPSG_GDA2020_KAR2020 = 'urn:ogc:def:crs:EPSG::8027';

    /**
     * GDA2020 / KUN2020
     * Extent: Australia - Western Australia - Kununurra area onshore below 200m AHD
     * Replaces GDA94 / KUN94 (CRS code 10461).
     */
    public const EPSG_GDA2020_KUN2020 = 'urn:ogc:def:crs:EPSG::8028';

    /**
     * GDA2020 / LCG2020
     * Extent: Australia - Western Australia - Lancelin area onshore below 200m AHD
     * Replaces GDA94 / LCG94 (CRS code 10462).
     */
    public const EPSG_GDA2020_LCG2020 = 'urn:ogc:def:crs:EPSG::8029';

    /**
     * GDA2020 / MGA zone 46
     * Extent: Cocos (Keeling) Islands - offshore west of 96°E.
     */
    public const EPSG_GDA2020_MGA_ZONE_46 = 'urn:ogc:def:crs:EPSG::7846';

    /**
     * GDA2020 / MGA zone 47
     * Extent: Cocos (Keeling) Islands east of 96°E.
     */
    public const EPSG_GDA2020_MGA_ZONE_47 = 'urn:ogc:def:crs:EPSG::7847';

    /**
     * GDA2020 / MGA zone 48
     * Extent: Australia - offshore west of 108°E. Christmas Island west of 108°E.
     */
    public const EPSG_GDA2020_MGA_ZONE_48 = 'urn:ogc:def:crs:EPSG::7848';

    /**
     * GDA2020 / MGA zone 49
     * Extent: Australia west of 114°E. Christmas Island - offshore east of 108°E.
     */
    public const EPSG_GDA2020_MGA_ZONE_49 = 'urn:ogc:def:crs:EPSG::7849';

    /**
     * GDA2020 / MGA zone 50
     * Extent: Australia between 114°E and 120°E.
     */
    public const EPSG_GDA2020_MGA_ZONE_50 = 'urn:ogc:def:crs:EPSG::7850';

    /**
     * GDA2020 / MGA zone 51
     * Extent: Australia between 120°E and 126°E.
     */
    public const EPSG_GDA2020_MGA_ZONE_51 = 'urn:ogc:def:crs:EPSG::7851';

    /**
     * GDA2020 / MGA zone 52
     * Extent: Australia between 126°E and 132°E.
     */
    public const EPSG_GDA2020_MGA_ZONE_52 = 'urn:ogc:def:crs:EPSG::7852';

    /**
     * GDA2020 / MGA zone 53
     * Extent: Australia between 132°E and 138°E.
     */
    public const EPSG_GDA2020_MGA_ZONE_53 = 'urn:ogc:def:crs:EPSG::7853';

    /**
     * GDA2020 / MGA zone 54
     * Extent: Australia between 138°E and 144°E.
     */
    public const EPSG_GDA2020_MGA_ZONE_54 = 'urn:ogc:def:crs:EPSG::7854';

    /**
     * GDA2020 / MGA zone 55
     * Extent: Australia between 144°E and 150°E.
     */
    public const EPSG_GDA2020_MGA_ZONE_55 = 'urn:ogc:def:crs:EPSG::7855';

    /**
     * GDA2020 / MGA zone 56
     * Extent: Australia between 150°E and 156°E.
     */
    public const EPSG_GDA2020_MGA_ZONE_56 = 'urn:ogc:def:crs:EPSG::7856';

    /**
     * GDA2020 / MGA zone 57
     * Extent: Australia including Lord Howe Island and Macquarie Island between 156°E and 162°E.
     */
    public const EPSG_GDA2020_MGA_ZONE_57 = 'urn:ogc:def:crs:EPSG::7857';

    /**
     * GDA2020 / MGA zone 58
     * Extent: Australia - offshore east of 162°E. Norfolk Island west of 168°E.
     */
    public const EPSG_GDA2020_MGA_ZONE_58 = 'urn:ogc:def:crs:EPSG::7858';

    /**
     * GDA2020 / MGA zone 59
     * Extent: Norfolk Island - offshore east of 168°E.
     */
    public const EPSG_GDA2020_MGA_ZONE_59 = 'urn:ogc:def:crs:EPSG::7859';

    /**
     * GDA2020 / MRCG2020
     * Extent: Australia - Western Australia - Margaret River area onshore below 200m AHD
     * Replaces GDA94 / MRCG94 (CRS code 10463).
     */
    public const EPSG_GDA2020_MRCG2020 = 'urn:ogc:def:crs:EPSG::8030';

    /**
     * GDA2020 / NSW Lambert
     * Extent: Australia - New South Wales.
     */
    public const EPSG_GDA2020_NSW_LAMBERT = 'urn:ogc:def:crs:EPSG::8058';

    /**
     * GDA2020 / PCG2020
     * Extent: Australia - Western Australia - Perth area onshore below 165m AHD
     * Replaces GDA94 / PCG94 (CRS code 10464).
     */
    public const EPSG_GDA2020_PCG2020 = 'urn:ogc:def:crs:EPSG::8031';

    /**
     * GDA2020 / PHG2020
     * Extent: Australia - Western Australia - Port Hedland area onshore
     * Replaces GDA94 / PHG94 (CRS code 10465).
     */
    public const EPSG_GDA2020_PHG2020 = 'urn:ogc:def:crs:EPSG::8032';

    /**
     * GDA2020 / SA Lambert
     * Extent: Australia - South Australia.
     */
    public const EPSG_GDA2020_SA_LAMBERT = 'urn:ogc:def:crs:EPSG::8059';

    /**
     * GDA2020 / Vicgrid
     * Extent: Australia - Victoria
     * May also be used to display Victoria, New South Wales, Tasmania and South Australia as a single entity.
     */
    public const EPSG_GDA2020_VICGRID = 'urn:ogc:def:crs:EPSG::7899';

    /**
     * GDA94 / ALB94
     * Extent: Australia - Western Australia - Albany area onshore below 190m AHD
     * Replaced by GDA2020 / ALB2020 (CRS code 8013).
     */
    public const EPSG_GDA94_ALB94 = 'urn:ogc:def:crs:EPSG::10448';

    /**
     * GDA94 / Australian Albers
     * Extent: Australia - Australian Capital Territory; New South Wales; Northern Territory; Queensland; South
     * Australia; Tasmania; Western Australia; Victoria.
     */
    public const EPSG_GDA94_AUSTRALIAN_ALBERS = 'urn:ogc:def:crs:EPSG::3577';

    /**
     * GDA94 / Australia Telstra LCC
     * Extent: Australia - Australian Capital Territory; New South Wales; Northern Territory; Queensland; South
     * Australia; Tasmania; Western Australia; Victoria.
     */
    public const EPSG_GDA94_AUSTRALIA_TELSTRA_LCC = 'urn:ogc:def:crs:EPSG::26019';

    /**
     * GDA94 / BCG94
     * Extent: Australia - Western Australia - Busselton area onshore below 250m AHD
     * Replaced by GDA2020 / BCG2020 (CRS code 8016).
     */
    public const EPSG_GDA94_BCG94 = 'urn:ogc:def:crs:EPSG::10451';

    /**
     * GDA94 / BCSG02
     * Extent: Australia - Brisbane and surrounding area. Also applicable in other local authorities in south-east
     * Queensland (Gold Coast, Logan, Ipswich, Scenic Rim, Redland, Moreton Bay, Sunshine Coast, Noosa, eastern part of
     * Gympie, eastern part of Fraser Coast) and north-east New South Wales (Tweed, Byron, Lismore, Kyogle, Ballina and
     * Richmond Valley)
     * Replaced by GDA2020 / BCSG2020 (CRS code 20047) from 2022-07-01.
     */
    public const EPSG_GDA94_BCSG02 = 'urn:ogc:def:crs:EPSG::3113';

    /**
     * GDA94 / BIO94
     * Extent: Australia - Western Australia - Barrow Island and Onslow area onshore
     * Replaced by GDA2020 / BIO2020 (CRS code 8014).
     */
    public const EPSG_GDA94_BIO94 = 'urn:ogc:def:crs:EPSG::10449';

    /**
     * GDA94 / BRO94
     * Extent: Australia - Western Australia - Broome area onshore below 130m AHD
     * Replaced by GDA2020 / BRO2020 (CRS code 8015).
     */
    public const EPSG_GDA94_BRO94 = 'urn:ogc:def:crs:EPSG::10450';

    /**
     * GDA94 / CARN94
     * Extent: Australia - Western Australia - Carnarvon area onshore
     * Replaced by GDA2020 / CARN2020 (CRS code 8017).
     */
    public const EPSG_GDA94_CARN94 = 'urn:ogc:def:crs:EPSG::10452';

    /**
     * GDA94 / CIG94
     * Extent: Christmas Island - onshore
     * Usage restricted to areas below 290m above sea level. Replaces CIG85 and WGS 84 / CIG92 (CRS codes 6715 and
     * 6721). Replaced by GDA2020 / CIG2020 (CRS code 8018).
     */
    public const EPSG_GDA94_CIG94 = 'urn:ogc:def:crs:EPSG::6721';

    /**
     * GDA94 / CKIG94
     * Extent: Cocos (Keeling) Islands - onshore
     * Replaces WGS 84 / CKIG92 (CRS code 6722). Replaced by GDA2020 / CKIG2020 (CRS code 8019).
     */
    public const EPSG_GDA94_CKIG94 = 'urn:ogc:def:crs:EPSG::6723';

    /**
     * GDA94 / COL94
     * Extent: Australia - Western Australia - Collie area between 50m and 310m AHD
     * Replaced by GDA2020 / COL2020 (CRS code 8020).
     */
    public const EPSG_GDA94_COL94 = 'urn:ogc:def:crs:EPSG::10453';

    /**
     * GDA94 / ESP94
     * Extent: Australia - Western Australia - Esperance area onshore
     * Replaced by GDA2020 / ESP2020 (CRS code 8021).
     */
    public const EPSG_GDA94_ESP94 = 'urn:ogc:def:crs:EPSG::10454';

    /**
     * GDA94 / EXM94
     * Extent: Australia - Western Australia - Exmouth area onshore below 160m AHD
     * Replaced by GDA2020 / EXM2020 (CRS code 8022).
     */
    public const EPSG_GDA94_EXM94 = 'urn:ogc:def:crs:EPSG::10455';

    /**
     * GDA94 / GCG94
     * Extent: Australia - Western Australia - Geraldton area onshore below 195m AHD
     * Replaced by GDA2020 / GCG2020 (CRS code 8023).
     */
    public const EPSG_GDA94_GCG94 = 'urn:ogc:def:crs:EPSG::10456';

    /**
     * GDA94 / Geoscience Australia Lambert
     * Extent: Australia - Australian Capital Territory; New South Wales; Northern Territory; Queensland; South
     * Australia; Tasmania; Western Australia; Victoria
     * See also WGS 84 / ACRESLC (CRS code 4462).
     */
    public const EPSG_GDA94_GEOSCIENCE_AUSTRALIA_LAMBERT = 'urn:ogc:def:crs:EPSG::3112';

    /**
     * GDA94 / GOLD94
     * Extent: Australia - Western Australia - Kalgoorlie area
     * Replaced by GDA2020 / GOLD2020 (CRS code 8024).
     */
    public const EPSG_GDA94_GOLD94 = 'urn:ogc:def:crs:EPSG::10457';

    /**
     * GDA94 / JCG94
     * Extent: Australia - Western Australia - Jurien Bay area onshore below 200m AHD
     * Replaced by GDA2020 / JCG2020 (CRS code 8025).
     */
    public const EPSG_GDA94_JCG94 = 'urn:ogc:def:crs:EPSG::10458';

    /**
     * GDA94 / KALB94
     * Extent: Australia - Western Australia - Kalbarri area onshore
     * Replaced by GDA2020 / KALB2020 (CRS code 8026).
     */
    public const EPSG_GDA94_KALB94 = 'urn:ogc:def:crs:EPSG::10459';

    /**
     * GDA94 / KAR94
     * Extent: Australia - Western Australia - Karratha area onshore
     * Replaced by GDA2020 / KAR2020 (CRS code 8027).
     */
    public const EPSG_GDA94_KAR94 = 'urn:ogc:def:crs:EPSG::10460';

    /**
     * GDA94 / KUN94
     * Extent: Australia - Western Australia - Kununurra area onshore below 200m AHD
     * Replaced by GDA2020 / KUN2020 (CRS code 8028).
     */
    public const EPSG_GDA94_KUN94 = 'urn:ogc:def:crs:EPSG::10461';

    /**
     * GDA94 / LCG94
     * Extent: Australia - Western Australia - Lancelin area onshore below 200m AHD
     * Replaced by GDA2020 / LCG2020 (CRS code 8029).
     */
    public const EPSG_GDA94_LCG94 = 'urn:ogc:def:crs:EPSG::10462';

    /**
     * GDA94 / MGA zone 46
     * Extent: Cocos (Keeling) Islands - offshore west of 96°E.
     */
    public const EPSG_GDA94_MGA_ZONE_46 = 'urn:ogc:def:crs:EPSG::6736';

    /**
     * GDA94 / MGA zone 47
     * Extent: Cocos (Keeling) Islands east of 96°E.
     */
    public const EPSG_GDA94_MGA_ZONE_47 = 'urn:ogc:def:crs:EPSG::6737';

    /**
     * GDA94 / MGA zone 48
     * Extent: Australia - offshore west of 108°E. Christmas Island west of 108°E
     * Note: For Dataset releases from 2012-01 to 2014-02 (v7.9.4 to v8.3.3) status of this record status was shown as
     * deprecated as area is outside the EEZ. Reinstated to valid after ratification of extensions of limit of
     * Australian continental shelf.
     */
    public const EPSG_GDA94_MGA_ZONE_48 = 'urn:ogc:def:crs:EPSG::28348';

    /**
     * GDA94 / MGA zone 49
     * Extent: Australia west of 114°E. Christmas Island - offshore east of 108°E.
     */
    public const EPSG_GDA94_MGA_ZONE_49 = 'urn:ogc:def:crs:EPSG::28349';

    /**
     * GDA94 / MGA zone 50
     * Extent: Australia between 114°E and 120°E.
     */
    public const EPSG_GDA94_MGA_ZONE_50 = 'urn:ogc:def:crs:EPSG::28350';

    /**
     * GDA94 / MGA zone 51
     * Extent: Australia between 120°E and 126°E.
     */
    public const EPSG_GDA94_MGA_ZONE_51 = 'urn:ogc:def:crs:EPSG::28351';

    /**
     * GDA94 / MGA zone 52
     * Extent: Australia between 126°E and 132°E.
     */
    public const EPSG_GDA94_MGA_ZONE_52 = 'urn:ogc:def:crs:EPSG::28352';

    /**
     * GDA94 / MGA zone 53
     * Extent: Australia between 132°E and 138°E.
     */
    public const EPSG_GDA94_MGA_ZONE_53 = 'urn:ogc:def:crs:EPSG::28353';

    /**
     * GDA94 / MGA zone 54
     * Extent: Australia between 138°E and 144°E.
     */
    public const EPSG_GDA94_MGA_ZONE_54 = 'urn:ogc:def:crs:EPSG::28354';

    /**
     * GDA94 / MGA zone 55
     * Extent: Australia between 144°E and 150°E.
     */
    public const EPSG_GDA94_MGA_ZONE_55 = 'urn:ogc:def:crs:EPSG::28355';

    /**
     * GDA94 / MGA zone 56
     * Extent: Australia between 150°E and 156°E.
     */
    public const EPSG_GDA94_MGA_ZONE_56 = 'urn:ogc:def:crs:EPSG::28356';

    /**
     * GDA94 / MGA zone 57
     * Extent: Australia including Lord Howe Island and Macquarie Island between 156°E and 162°E.
     */
    public const EPSG_GDA94_MGA_ZONE_57 = 'urn:ogc:def:crs:EPSG::28357';

    /**
     * GDA94 / MGA zone 58
     * Extent: Australia - offshore east of 162°E. Norfolk Island west of 168°E.
     */
    public const EPSG_GDA94_MGA_ZONE_58 = 'urn:ogc:def:crs:EPSG::28358';

    /**
     * GDA94 / MGA zone 59
     * Extent: Norfolk Island - offshore east of 168°E.
     */
    public const EPSG_GDA94_MGA_ZONE_59 = 'urn:ogc:def:crs:EPSG::6738';

    /**
     * GDA94 / MRCG94
     * Extent: Australia - Western Australia - Margaret River area onshore below 200m AHD
     * Replaced by GDA2020 / MRCG2020 (CRS code 8030).
     */
    public const EPSG_GDA94_MRCG94 = 'urn:ogc:def:crs:EPSG::10463';

    /**
     * GDA94 / NSW Lambert
     * Extent: Australia - New South Wales.
     */
    public const EPSG_GDA94_NSW_LAMBERT = 'urn:ogc:def:crs:EPSG::3308';

    /**
     * GDA94 / PCG94
     * Extent: Australia - Western Australia - Perth area onshore below 165m AHD
     * Replaced by GDA2020 / PCG2020 (CRS code 8031).
     */
    public const EPSG_GDA94_PCG94 = 'urn:ogc:def:crs:EPSG::10464';

    /**
     * GDA94 / PHG94
     * Extent: Australia - Western Australia - Port Hedland area onshore
     * Replaced by GDA2020 / PHG2020 (CRS code 8032).
     */
    public const EPSG_GDA94_PHG94 = 'urn:ogc:def:crs:EPSG::10465';

    /**
     * GDA94 / SA Lambert
     * Extent: Australia - South Australia.
     */
    public const EPSG_GDA94_SA_LAMBERT = 'urn:ogc:def:crs:EPSG::3107';

    /**
     * GDA94 / Vicgrid
     * Extent: Australia - Victoria
     * May also be used to display Victoria, New South Wales, Tasmania and South Australia as a single entity. Replaces
     * Vicgrid66 (CRS code 3110) with effect from 2nd February 2000.
     */
    public const EPSG_GDA94_VICGRID = 'urn:ogc:def:crs:EPSG::3111';

    /**
     * GDA94 / WEIPA94
     * Extent: Australia - Queensland - Weipa area between 141°30'E and 142°30'E.
     */
    public const EPSG_GDA94_WEIPA94 = 'urn:ogc:def:crs:EPSG::8391';

    /**
     * GDBD2009 / Brunei BRSO
     * Extent: Brunei Darussalam
     * Replaces Timbalai 1948 / RSO Borneo (CRS codes 29871 and 29873).
     */
    public const EPSG_GDBD2009_BRUNEI_BRSO = 'urn:ogc:def:crs:EPSG::5247';

    /**
     * GDM2000 (2006) / Johor Grid
     * Extent: Malaysia - Peninsular Malaysia - Johor
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 / Johor Grid. Replaced by
     * GDM2020 / Johor Grid.
     */
    public const EPSG_GDM2000_2006_JOHOR_GRID = 'urn:ogc:def:crs:EPSG::25299';

    /**
     * GDM2000 (2006) / Kedah and Perlis Grid
     * Extent: Malaysia - Peninsular Malaysia - Kedah and Perlis
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 / Kedah and Perlis Grid.
     * Replaced by GDM2020 / Kedah and Perlis Grid.
     */
    public const EPSG_GDM2000_2006_KEDAH_AND_PERLIS_GRID = 'urn:ogc:def:crs:EPSG::25311';

    /**
     * GDM2000 (2006) / Kelantan Grid
     * Extent: Malaysia - Peninsular Malaysia - Kelantan
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 / Kelantan Grid. Replaced by
     * GDM2020 / Kelantan Grid.
     */
    public const EPSG_GDM2000_2006_KELANTAN_GRID = 'urn:ogc:def:crs:EPSG::25313';

    /**
     * GDM2000 (2006) / Pahang Grid
     * Extent: Malaysia - Peninsular Malaysia - Pahang
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 / Pahang Grid. Replaced by
     * GDM2020 / Pahang Grid.
     */
    public const EPSG_GDM2000_2006_PAHANG_GRID = 'urn:ogc:def:crs:EPSG::25307';

    /**
     * GDM2000 (2006) / Perak Grid
     * Extent: Malaysia - Peninsular Malaysia - Perak
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 / Perak Revised Grid. Replaced
     * by GDM2020 / Perak Grid.
     */
    public const EPSG_GDM2000_2006_PERAK_GRID = 'urn:ogc:def:crs:EPSG::25312';

    /**
     * GDM2000 (2006) / Pinang Grid
     * Extent: Malaysia - Peninsular Malaysia - Pulau Pinang - Pinang (Penang) Island and Seberang Perai (Province
     * Wellesley)
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 / Pinang Grid). Replaced by
     * GDM2020 / Pinang Grid.
     */
    public const EPSG_GDM2000_2006_PINANG_GRID = 'urn:ogc:def:crs:EPSG::25310';

    /**
     * GDM2000 (2006) / Selangor Grid
     * Extent: Malaysia - Peninsular Malaysia - Selangor
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 / Selangor Grid. Replaced by
     * GDM2020 / Selangor Grid.
     */
    public const EPSG_GDM2000_2006_SELANGOR_GRID = 'urn:ogc:def:crs:EPSG::25308';

    /**
     * GDM2000 (2006) / Sembilan and Melaka Grid
     * Extent: Malaysia - Peninsular Malaysia - Negeri Sembilan and Melaka
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 / Sembilan and Melaka Grid.
     * Replaced by GDM2020 / Sembilan and Melaka Grid.
     */
    public const EPSG_GDM2000_2006_SEMBILAN_AND_MELAKA_GRID = 'urn:ogc:def:crs:EPSG::25300';

    /**
     * GDM2000 (2006) / Terengganu Grid
     * Extent: Malaysia - Peninsular Malaysia - Terengganu
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 / Terengganu Grid. Replaced by
     * GDM2020 / Terengganu Grid.
     */
    public const EPSG_GDM2000_2006_TERENGGANU_GRID = 'urn:ogc:def:crs:EPSG::25309';

    /**
     * GDM2000 / East Malaysia BRSO
     * Extent: Malaysia - Sabah and Sarawak
     * Replaces Timbalai 1948 / RSO Borneo (CRS codes 29871-73).
     */
    public const EPSG_GDM2000_EAST_MALAYSIA_BRSO = 'urn:ogc:def:crs:EPSG::3376';

    /**
     * @deprecated use EPSG_GDM2000_JOHOR_GRID_E_N instead
     */
    public const EPSG_GDM2000_JOHOR_GRID = 'urn:ogc:def:crs:EPSG::3377';

    /**
     * GDM2000 / Johor Grid (E-N)
     * Extent: Malaysia - Peninsular Malaysia - Johor
     * Replaces Kertau 1968 / Johor Grid (CRS code 4390). Replaced by GDM2000 (2006) / Johor Grid. See GDM2000 / Johor
     * Grid (N-E) (CRS code 12461) for alternative CRS with north-east axis order.
     */
    public const EPSG_GDM2000_JOHOR_GRID_E_N = 'urn:ogc:def:crs:EPSG::3377';

    /**
     * GDM2000 / Johor Grid (N-E)
     * Extent: Malaysia - Peninsular Malaysia - Johor
     * Replaces Kertau 1968 / Johor Grid (CRS code 4390). Replaced by GDM2000 (2006) / Johor Grid. See GDM2000 / Johor
     * Grid (CRS code 3377) for alternative CRS with east-north axis order.
     */
    public const EPSG_GDM2000_JOHOR_GRID_N_E = 'urn:ogc:def:crs:EPSG::12461';

    /**
     * @deprecated use EPSG_GDM2000_KEDAH_AND_PERLIS_GRID_E_N instead
     */
    public const EPSG_GDM2000_KEDAH_AND_PERLIS_GRID = 'urn:ogc:def:crs:EPSG::3383';

    /**
     * GDM2000 / Kedah and Perlis Grid (E-N)
     * Extent: Malaysia - Peninsular Malaysia - Kedah and Perlis
     * Replaces Kertau 1968 / Kedah and Perlis Grid (CRS code 4396). Replaced by GDM2000 (2006) / Kedah and Perlis
     * Grid. See GDM2000 / Kedah and Perlis Grid (N-E) (CRS code 12499) for alternative CRS with north-east axis order.
     */
    public const EPSG_GDM2000_KEDAH_AND_PERLIS_GRID_E_N = 'urn:ogc:def:crs:EPSG::3383';

    /**
     * GDM2000 / Kedah and Perlis Grid (N-E)
     * Extent: Malaysia - Peninsular Malaysia - Kedah and Perlis
     * Replaces Kertau 1968 / Kedah and Perlis Grid (CRS code 4396). Replaced by GDM2000 (2006) / Kedah and Perlis
     * Grid. See GDM2000 / Kedah and Perlis Grid (E-N) (CRS code 3383) for alternative CRS with east-north axis order.
     */
    public const EPSG_GDM2000_KEDAH_AND_PERLIS_GRID_N_E = 'urn:ogc:def:crs:EPSG::12499';

    /**
     * @deprecated use EPSG_GDM2000_KELANTAN_GRID_E_N instead
     */
    public const EPSG_GDM2000_KELANTAN_GRID = 'urn:ogc:def:crs:EPSG::3385';

    /**
     * GDM2000 / Kelantan Grid (E-N)
     * Extent: Malaysia - Peninsular Malaysia - Kelantan
     * Replaces Kertau 1968 / Kelantan Grid (CRS code 4398). Replaced by GDM2000 (2006) / Kelantan Grid. See GDM2000 /
     * Kelantan Grid (N-E) (CRS code 12504) for alternative CRS with north-east axis order.
     */
    public const EPSG_GDM2000_KELANTAN_GRID_E_N = 'urn:ogc:def:crs:EPSG::3385';

    /**
     * GDM2000 / Kelantan Grid (N-E)
     * Extent: Malaysia - Peninsular Malaysia - Kelantan
     * Replaces Kertau 1968 / Kelantan Grid (CRS code 4398). Replaced by GDM2000 (2006) / Kelantan Grid. See GDM2000 /
     * Kelantan Grid (E-N) (CRS code 3385) for alternative CRS with east-north axis order.
     */
    public const EPSG_GDM2000_KELANTAN_GRID_N_E = 'urn:ogc:def:crs:EPSG::12504';

    /**
     * @deprecated use EPSG_GDM2000_PAHANG_GRID_E_N instead
     */
    public const EPSG_GDM2000_PAHANG_GRID = 'urn:ogc:def:crs:EPSG::3379';

    /**
     * GDM2000 / Pahang Grid (E-N)
     * Extent: Malaysia - Peninsular Malaysia - Pahang
     * Replaces Kertau 1968 / Pahang Grid (CRS code 4392). Replaced by GDM2000 (2006) / Pahang Grid. See GDM2000 /
     * Pahang Grid (N-E) (CRS code 12463) for alternative CRS with north-east axis order.
     */
    public const EPSG_GDM2000_PAHANG_GRID_E_N = 'urn:ogc:def:crs:EPSG::3379';

    /**
     * GDM2000 / Pahang Grid (N-E)
     * Extent: Malaysia - Peninsular Malaysia - Pahang
     * Replaces Kertau 1968 / Pahang Grid (CRS code 4392). Replaced by GDM2000 (2006) / Pahang Grid. See GDM2000 /
     * Pahang Grid (CRS code 3379) for alternative CRS with east-north axis order.
     */
    public const EPSG_GDM2000_PAHANG_GRID_N_E = 'urn:ogc:def:crs:EPSG::12463';

    /**
     * GDM2000 / Peninsula RSO
     * Extent: Malaysia - Peninsular Malaysia
     * Replaces Kertau (RSO) / RSO Malaya (CRS codes 3167-68).
     */
    public const EPSG_GDM2000_PENINSULA_RSO = 'urn:ogc:def:crs:EPSG::3375';

    /**
     * @deprecated use EPSG_GDM2000_PERAK_GRID_E_N instead
     */
    public const EPSG_GDM2000_PERAK_GRID = 'urn:ogc:def:crs:EPSG::3384';

    /**
     * GDM2000 / Perak Grid (E-N)
     * Extent: Malaysia - Peninsular Malaysia - Perak
     * Replaces Kertau 1968 / Perak Revised Grid (CRS code 4397). Replaced by GDM2000 (2006) / Perak Grid. See GDM2000
     * / Perak Grid (N-E) (CRS code 12500) for alternative CRS with north-east axis order.
     */
    public const EPSG_GDM2000_PERAK_GRID_E_N = 'urn:ogc:def:crs:EPSG::3384';

    /**
     * GDM2000 / Perak Grid (N-E)
     * Extent: Malaysia - Peninsular Malaysia - Perak
     * Replaces Kertau 1968 / Perak Revised Grid (CRS code 4397). Replaced by GDM2000 (2006) / Perak Grid. See GDM2000
     * / Perak Grid (E-N) (CRS code 3384) for alternative CRS with east-north axis order.
     */
    public const EPSG_GDM2000_PERAK_GRID_N_E = 'urn:ogc:def:crs:EPSG::12500';

    /**
     * @deprecated use EPSG_GDM2000_PINANG_GRID_E_N instead
     */
    public const EPSG_GDM2000_PINANG_GRID = 'urn:ogc:def:crs:EPSG::3382';

    /**
     * GDM2000 / Pinang Grid (E-N)
     * Extent: Malaysia - Peninsular Malaysia - Pulau Pinang - Pinang (Penang) Island and Seberang Perai (Province
     * Wellesley)
     * Replaces Kertau 1968 / Pinang Grid (CRS code 4395). Replaced by GDM2000 (2006) / Pinang Grid. See GDM2000 /
     * Pinang Grid (N-E) (CRS code 12466) for alternative CRS with north-east axis order.
     */
    public const EPSG_GDM2000_PINANG_GRID_E_N = 'urn:ogc:def:crs:EPSG::3382';

    /**
     * GDM2000 / Pinang Grid (N-E)
     * Extent: Malaysia - Peninsular Malaysia - Pulau Pinang - Pinang (Penang) Island and Seberang Perai (Province
     * Wellesley)
     * Replaces Kertau 1968 / Pinang Grid (CRS code 4395). Replaced by GDM2000 (2006) / Pinang Grid. See GDM2000 /
     * Pinang Grid (E-N) (CRS code 3382) for alternative CRS with east-north axis order.
     */
    public const EPSG_GDM2000_PINANG_GRID_N_E = 'urn:ogc:def:crs:EPSG::12466';

    /**
     * @deprecated use EPSG_GDM2000_SELANGOR_GRID_E_N instead
     */
    public const EPSG_GDM2000_SELANGOR_GRID = 'urn:ogc:def:crs:EPSG::3380';

    /**
     * GDM2000 / Selangor Grid (E-N)
     * Extent: Malaysia - Peninsular Malaysia - Selangor
     * Replaces Kertau 1968 / Selangor Grid (CRS code 4393). Replaced by GDM2000 (2006) / Selangor Grid. See GDM2000 /
     * Selangor Grid (N-E) (CRS code 12464) for alternative CRS with north-east axis order.
     */
    public const EPSG_GDM2000_SELANGOR_GRID_E_N = 'urn:ogc:def:crs:EPSG::3380';

    /**
     * GDM2000 / Selangor Grid (N-E)
     * Extent: Malaysia - Peninsular Malaysia - Selangor
     * Replaces Kertau 1968 / Selangor Grid (CRS code 4393). Replaced by GDM2000 (2006) / Selangor Grid. See GDM2000 /
     * Selangor Grid (E-N) (CRS code 3380) for alternative CRS with east-north axis order.
     */
    public const EPSG_GDM2000_SELANGOR_GRID_N_E = 'urn:ogc:def:crs:EPSG::12464';

    /**
     * @deprecated use EPSG_GDM2000_SEMBILAN_AND_MELAKA_GRID_E_N instead
     */
    public const EPSG_GDM2000_SEMBILAN_AND_MELAKA_GRID = 'urn:ogc:def:crs:EPSG::3378';

    /**
     * GDM2000 / Sembilan and Melaka Grid (E-N)
     * Extent: Malaysia - Peninsular Malaysia - Negeri Sembilan and Melaka
     * Replaces Kertau 1968 / Sembilan and Melaka Grid (CRS code 4391). Replaced by GDM2000 (2006) / Sembilan and
     * Melaka Grid. See GDM2000 / Sembilan and Melaka Grid (N-E) (CRS code 12462) for alternative CRS with north-east
     * axis order.
     */
    public const EPSG_GDM2000_SEMBILAN_AND_MELAKA_GRID_E_N = 'urn:ogc:def:crs:EPSG::3378';

    /**
     * GDM2000 / Sembilan and Melaka Grid (N-E)
     * Extent: Malaysia - Peninsular Malaysia - Negeri Sembilan and Melaka
     * Replaces Kertau 1968 / Sembilan and Melaka Grid (CRS code 4391). Replaced by GDM2000 (2006) / Sembilan and
     * Melaka Grid. See GDM2000 / Sembilan and Melaka Grid (CRS code 3378) for alternative CRS with east-north axis
     * order.
     */
    public const EPSG_GDM2000_SEMBILAN_AND_MELAKA_GRID_N_E = 'urn:ogc:def:crs:EPSG::12462';

    /**
     * @deprecated use EPSG_GDM2000_TERENGGANU_GRID_E_N instead
     */
    public const EPSG_GDM2000_TERENGGANU_GRID = 'urn:ogc:def:crs:EPSG::3381';

    /**
     * GDM2000 / Terengganu Grid (E-N)
     * Extent: Malaysia - Peninsular Malaysia - Terengganu
     * Replaces Kertau 1968 / Terengganu Grid (CRS code 4394). Replaced by GDM2000 (2006) / Terengganu Grid. See
     * GDM2000 / Terengganu Grid (N-E) (CRS code 12465) for alternative CRS with north-east axis order.
     */
    public const EPSG_GDM2000_TERENGGANU_GRID_E_N = 'urn:ogc:def:crs:EPSG::3381';

    /**
     * GDM2000 / Terengganu Grid (N-E)
     * Extent: Malaysia - Peninsular Malaysia - Terengganu
     * Replaces Kertau 1968 / Terengganu Grid (CRS code 4394). Replaced by GDM2000 (2006) / Terengganu Grid. See
     * GDM2000 / Terengganu Grid (E-N) (CRS code 3381) for alternative CRS with east-north axis order.
     */
    public const EPSG_GDM2000_TERENGGANU_GRID_N_E = 'urn:ogc:def:crs:EPSG::12465';

    /**
     * GDM2020 / Johor Grid
     * Extent: Malaysia - Peninsular Malaysia - Johor
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 (2006) / Johor Grid.
     */
    public const EPSG_GDM2020_JOHOR_GRID = 'urn:ogc:def:crs:EPSG::25314';

    /**
     * GDM2020 / Kedah and Perlis Grid
     * Extent: Malaysia - Peninsular Malaysia - Kedah and Perlis
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 (2006) / Kedah and Perlis Grid.
     */
    public const EPSG_GDM2020_KEDAH_AND_PERLIS_GRID = 'urn:ogc:def:crs:EPSG::25320';

    /**
     * GDM2020 / Kelantan Grid
     * Extent: Malaysia - Peninsular Malaysia - Kelantan
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 (2006) / Kelantan Grid.
     */
    public const EPSG_GDM2020_KELANTAN_GRID = 'urn:ogc:def:crs:EPSG::25322';

    /**
     * GDM2020 / Pahang Grid
     * Extent: Malaysia - Peninsular Malaysia - Pahang
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 (2006) / Pahang Grid.
     */
    public const EPSG_GDM2020_PAHANG_GRID = 'urn:ogc:def:crs:EPSG::25316';

    /**
     * GDM2020 / Perak Grid
     * Extent: Malaysia - Peninsular Malaysia - Perak
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 (2006) / Perak Grid.
     */
    public const EPSG_GDM2020_PERAK_GRID = 'urn:ogc:def:crs:EPSG::25321';

    /**
     * GDM2020 / Pinang Grid
     * Extent: Malaysia - Peninsular Malaysia - Pulau Pinang - Pinang (Penang) Island and Seberang Perai (Province
     * Wellesley)
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 (2006) / Pinang Grid.
     */
    public const EPSG_GDM2020_PINANG_GRID = 'urn:ogc:def:crs:EPSG::25319';

    /**
     * GDM2020 / Selangor Grid
     * Extent: Malaysia - Peninsular Malaysia - Selangor
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 (2006) / Selangor Grid.
     */
    public const EPSG_GDM2020_SELANGOR_GRID = 'urn:ogc:def:crs:EPSG::25317';

    /**
     * GDM2020 / Sembilan and Melaka Grid
     * Extent: Malaysia - Peninsular Malaysia - Negeri Sembilan and Melaka
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 (2006) / Sembilan and Melaka
     * Grid.
     */
    public const EPSG_GDM2020_SEMBILAN_AND_MELAKA_GRID = 'urn:ogc:def:crs:EPSG::25315';

    /**
     * GDM2020 / Terengganu Grid
     * Extent: Malaysia - Peninsular Malaysia - Terengganu
     * Used in the National Digital Cadastral Survey Database (NDCDB). Replaces GDM2000 (2006) / Terengganu Grid.
     */
    public const EPSG_GDM2020_TERENGGANU_GRID = 'urn:ogc:def:crs:EPSG::25318';

    /**
     * Georgia Geodetic Datum / Lambert
     * Extent: Georgia - onshore.
     */
    public const EPSG_GEORGIA_GEODETIC_DATUM_LAMBERT = 'urn:ogc:def:crs:EPSG::10833';

    /**
     * Georgia Geodetic Datum / UTM zone 37N (N-E)
     * Extent: Georgia - west of 42°E
     * For cadastre use Georgia Geodetic Datum / Lambert (CRS code 10833).
     */
    public const EPSG_GEORGIA_GEODETIC_DATUM_UTM_ZONE_37N_N_E = 'urn:ogc:def:crs:EPSG::10836';

    /**
     * Georgia Geodetic Datum / UTM zone 38N (N-E)
     * Extent: Georgia - east of 42°E
     * For cadastre use GGD / Lambert (CRS code 10833).
     */
    public const EPSG_GEORGIA_GEODETIC_DATUM_UTM_ZONE_38N_N_E = 'urn:ogc:def:crs:EPSG::10837';

    /**
     * GGD2015 / Guyana Map Grid
     * Extent: Guyana.
     */
    public const EPSG_GGD2015_GUYANA_MAP_GRID = 'urn:ogc:def:crs:EPSG::12525';

    /**
     * @deprecated use EPSG_GGRS87_TM87 instead
     */
    public const EPSG_GGRS87_GREEK_GRID = 'urn:ogc:def:crs:EPSG::2100';

    /**
     * GGRS87 / TM87
     * Extent: Greece - onshore west of 28°51'E
     * Oil industry uses ED50 / UTM zone 34N and ED50 / UTM zone 35N.
     */
    public const EPSG_GGRS87_TM87 = 'urn:ogc:def:crs:EPSG::2100';

    /**
     * GGRS87 / TM87 Kastellorizo
     * Extent: Greece - onshore east of 28°51'E - Kastellorizo
     * Oil industry uses ED50 / UTM zone 34N and ED50 / UTM zone 35N.
     */
    public const EPSG_GGRS87_TM87_KASTELLORIZO = 'urn:ogc:def:crs:EPSG::12193';

    /**
     * GR96 / EPSG Arctic zone 1-25
     * Extent: Arctic - between 87°50'N and 82°50'N, approximately 60°W to approximately 0°E. May be extended
     * westwards or eastwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_1_25 = 'urn:ogc:def:crs:EPSG::6050';

    /**
     * GR96 / EPSG Arctic zone 2-18
     * Extent: Arctic - between 84°30'N and 79°30'N, approximately 72°W to approximately 32°W. May be extended
     * eastwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_2_18 = 'urn:ogc:def:crs:EPSG::6051';

    /**
     * GR96 / EPSG Arctic zone 2-20
     * Extent: Arctic - between 84°30'N and 79°30'N, approximately 32°W to approximately 8°E. May be extended
     * westwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_2_20 = 'urn:ogc:def:crs:EPSG::6052';

    /**
     * GR96 / EPSG Arctic zone 3-29
     * Extent: Arctic - between 81°10'N and 76°10'N, Greenland west of approximately 54°W. May be extended eastwards
     * within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_3_29 = 'urn:ogc:def:crs:EPSG::6053';

    /**
     * GR96 / EPSG Arctic zone 3-31
     * Extent: Arctic - between 81°10'N and 76°10'N, approximately 54°W to approximately 24°W. May be extended
     * westwards or eastwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_3_31 = 'urn:ogc:def:crs:EPSG::6054';

    /**
     * GR96 / EPSG Arctic zone 3-33
     * Extent: Arctic - between 81°10'N and 76°10'N, approximately 24°W to approximately 2°E. May be extended
     * westwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_3_33 = 'urn:ogc:def:crs:EPSG::6055';

    /**
     * GR96 / EPSG Arctic zone 4-20
     * Extent: Arctic - between 77°50'N and 72°50'N, approximately 76°W to approximately 51°W. May be extended
     * eastwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_4_20 = 'urn:ogc:def:crs:EPSG::6056';

    /**
     * GR96 / EPSG Arctic zone 4-22
     * Extent: Arctic - between 77°50'N and 72°50'N, approximately 51°W to approximately 26°W. May be extended
     * westwards or eastwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_4_22 = 'urn:ogc:def:crs:EPSG::6057';

    /**
     * GR96 / EPSG Arctic zone 4-24
     * Extent: Arctic - between 77°50'N and 72°50'N, approximately 26°W to approximately 2°W. May be extended
     * westwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_4_24 = 'urn:ogc:def:crs:EPSG::6058';

    /**
     * GR96 / EPSG Arctic zone 5-41
     * Extent: Arctic - between 74°30'N and 69°30'N, approximately 72°W to approximately 52°W. May be extended
     * eastwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_5_41 = 'urn:ogc:def:crs:EPSG::6059';

    /**
     * GR96 / EPSG Arctic zone 5-43
     * Extent: Arctic - between 74°30'N and 69°30'N, approximately 52°W to approximately 32°W. May be extended
     * westwards or eastwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_5_43 = 'urn:ogc:def:crs:EPSG::6060';

    /**
     * GR96 / EPSG Arctic zone 5-45
     * Extent: Arctic - between 74°30'N and 69°30'N, approximately 32°W to approximately 12°W. May be extended
     * westwards or eastwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_5_45 = 'urn:ogc:def:crs:EPSG::6061';

    /**
     * GR96 / EPSG Arctic zone 6-26
     * Extent: Arctic - between 71°10'N and 66°10'N, approximately 65°W to approximately 47°W. May be extended
     * westwards or eastwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_6_26 = 'urn:ogc:def:crs:EPSG::6062';

    /**
     * GR96 / EPSG Arctic zone 6-28
     * Extent: Arctic - between 71°10'N and 66°10'N, approximately 47°W to approximately 29°W. May be extended
     * westwards or eastwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_6_28 = 'urn:ogc:def:crs:EPSG::6063';

    /**
     * GR96 / EPSG Arctic zone 6-30
     * Extent: Arctic - between 71°10'N and 66°10'N, approximately 29°W to approximately 11°W. May be extended
     * westwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_6_30 = 'urn:ogc:def:crs:EPSG::6064';

    /**
     * GR96 / EPSG Arctic zone 7-11
     * Extent: Arctic - between 67°50'N and 62°50'N, approximately 59°W to approximately 42°W. May be extended
     * eastwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_7_11 = 'urn:ogc:def:crs:EPSG::6065';

    /**
     * GR96 / EPSG Arctic zone 7-13
     * Extent: Arctic - between 67°50'N and 62°50'N, approximately 42°W to approximately 25°W. May be extended
     * westwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_7_13 = 'urn:ogc:def:crs:EPSG::6066';

    /**
     * GR96 / EPSG Arctic zone 8-20
     * Extent: Arctic - between 64°30'N and 59°30'N, approximately 59°W to approximately 44°W. May be extended
     * eastwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_8_20 = 'urn:ogc:def:crs:EPSG::6067';

    /**
     * GR96 / EPSG Arctic zone 8-22
     * Extent: Arctic - between 64°30'N and 59°30'N, approximately 44°W to approximately 29°W. May be extended
     * westwards within the latitude limits.
     */
    public const EPSG_GR96_EPSG_ARCTIC_ZONE_8_22 = 'urn:ogc:def:crs:EPSG::6068';

    /**
     * GR96 / UTM zone 18N
     * Extent: Greenland - west of 72°W.
     */
    public const EPSG_GR96_UTM_ZONE_18N = 'urn:ogc:def:crs:EPSG::3178';

    /**
     * GR96 / UTM zone 19N
     * Extent: Greenland - between 72°W and 66°W.
     */
    public const EPSG_GR96_UTM_ZONE_19N = 'urn:ogc:def:crs:EPSG::3179';

    /**
     * GR96 / UTM zone 20N
     * Extent: Greenland - between 66°W and 60°W.
     */
    public const EPSG_GR96_UTM_ZONE_20N = 'urn:ogc:def:crs:EPSG::3180';

    /**
     * GR96 / UTM zone 21N
     * Extent: Greenland - between 60°W and 54°W, south of 84°N.
     */
    public const EPSG_GR96_UTM_ZONE_21N = 'urn:ogc:def:crs:EPSG::3181';

    /**
     * GR96 / UTM zone 22N
     * Extent: Greenland - between 54°W and 48°W, south of 84°N.
     */
    public const EPSG_GR96_UTM_ZONE_22N = 'urn:ogc:def:crs:EPSG::3182';

    /**
     * GR96 / UTM zone 23N
     * Extent: Greenland - between 48°W and 42°W, south of 84°N.
     */
    public const EPSG_GR96_UTM_ZONE_23N = 'urn:ogc:def:crs:EPSG::3183';

    /**
     * GR96 / UTM zone 24N
     * Extent: Greenland - between 42°W and 36°W, south of 84°N.
     */
    public const EPSG_GR96_UTM_ZONE_24N = 'urn:ogc:def:crs:EPSG::3184';

    /**
     * GR96 / UTM zone 25N
     * Extent: Greenland - between 36°W and 30°W, south of 84°N.
     */
    public const EPSG_GR96_UTM_ZONE_25N = 'urn:ogc:def:crs:EPSG::3185';

    /**
     * GR96 / UTM zone 26N
     * Extent: Greenland - between 30°W and 24°W, south of 84°N.
     */
    public const EPSG_GR96_UTM_ZONE_26N = 'urn:ogc:def:crs:EPSG::3186';

    /**
     * GR96 / UTM zone 27N
     * Extent: Greenland - between 24°W and 18°W, south of 84°N.
     */
    public const EPSG_GR96_UTM_ZONE_27N = 'urn:ogc:def:crs:EPSG::3187';

    /**
     * GR96 / UTM zone 28N
     * Extent: Greenland - between 18°W and 12°W, south of 84°N.
     */
    public const EPSG_GR96_UTM_ZONE_28N = 'urn:ogc:def:crs:EPSG::3188';

    /**
     * GR96 / UTM zone 29N
     * Extent: Greenland - 12°W to 6°W, south of 84°N.
     */
    public const EPSG_GR96_UTM_ZONE_29N = 'urn:ogc:def:crs:EPSG::3189';

    /**
     * Grand Cayman National Grid 1959
     * Extent: Cayman Islands - Grand Cayman.
     */
    public const EPSG_GRAND_CAYMAN_NATIONAL_GRID_1959 = 'urn:ogc:def:crs:EPSG::6128';

    /**
     * Grand Comoros / UTM zone 38S
     * Extent: Comoros - Njazidja (Grande Comore).
     */
    public const EPSG_GRAND_COMOROS_UTM_ZONE_38S = 'urn:ogc:def:crs:EPSG::2999';

    /**
     * Grenada 1953 / British West Indies Grid
     * Extent: Grenada and southern Grenadine Islands - onshore.
     */
    public const EPSG_GRENADA_1953_BRITISH_WEST_INDIES_GRID = 'urn:ogc:def:crs:EPSG::2003';

    /**
     * GSB reconstruction east-orientated
     * Extent: Denmark - Bornholm onshore
     * Reconstruction through CT ETRS89 to GSB-IRF (1) and projection GSB-reconstruction (codes 10263 and 10261) to
     * emulate the historic Generalstabens System LCC projCRS but with axis direction flip: W (GSB) = E (GSB e-o) * -1,
     * N (GSB) = N (GSB e-o).
     */
    public const EPSG_GSB_RECONSTRUCTION_EAST_ORIENTATED = 'urn:ogc:def:crs:EPSG::10262';

    /**
     * GSK-2011 / Gauss-Kruger CM 105E
     * Extent: Russia - onshore between 102°E and 108°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 18 (code 20918).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_105E = 'urn:ogc:def:crs:EPSG::21018';

    /**
     * GSK-2011 / Gauss-Kruger CM 111E
     * Extent: Russia - onshore between 108°E and 114°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 19 (code 20919).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_111E = 'urn:ogc:def:crs:EPSG::21019';

    /**
     * GSK-2011 / Gauss-Kruger CM 117E
     * Extent: Russia - onshore between 114°E and 120°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 20 (code 20920).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_117E = 'urn:ogc:def:crs:EPSG::21020';

    /**
     * GSK-2011 / Gauss-Kruger CM 123E
     * Extent: Russia - onshore between 120°E and 126°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 21 (code 20921).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_123E = 'urn:ogc:def:crs:EPSG::21021';

    /**
     * GSK-2011 / Gauss-Kruger CM 129E
     * Extent: Russia - onshore between 126°E and 132°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 22 (code 20922).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_129E = 'urn:ogc:def:crs:EPSG::21022';

    /**
     * GSK-2011 / Gauss-Kruger CM 135E
     * Extent: Russia - onshore between 132°E and 138°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 23 (code 20923).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_135E = 'urn:ogc:def:crs:EPSG::21023';

    /**
     * GSK-2011 / Gauss-Kruger CM 141E
     * Extent: Russia - onshore between 138°E and 144°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 24 (code 20924).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_141E = 'urn:ogc:def:crs:EPSG::21024';

    /**
     * GSK-2011 / Gauss-Kruger CM 147E
     * Extent: Russia - onshore between 144°E and 150°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 25 (code 20925).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_147E = 'urn:ogc:def:crs:EPSG::21025';

    /**
     * GSK-2011 / Gauss-Kruger CM 153E
     * Extent: Russia - onshore between 150°E and 156°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 26 (code 20926).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_153E = 'urn:ogc:def:crs:EPSG::21026';

    /**
     * GSK-2011 / Gauss-Kruger CM 159E
     * Extent: Russia - onshore between 156°E and 162°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 27 (code 20927).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_159E = 'urn:ogc:def:crs:EPSG::21027';

    /**
     * GSK-2011 / Gauss-Kruger CM 165E
     * Extent: Russia - onshore between 162°E and 168°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 28 (code 20928).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_165E = 'urn:ogc:def:crs:EPSG::21028';

    /**
     * GSK-2011 / Gauss-Kruger CM 171E
     * Extent: Russia - onshore between 168°E and 174°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 29 (code 20929).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_171E = 'urn:ogc:def:crs:EPSG::21029';

    /**
     * GSK-2011 / Gauss-Kruger CM 171W
     * Extent: Russia - onshore east of 174°W
     * Truncated form of GSK-2011 / Gauss-Kruger zone 32 (code 20932).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_171W = 'urn:ogc:def:crs:EPSG::21032';

    /**
     * GSK-2011 / Gauss-Kruger CM 177E
     * Extent: Russia - onshore between 174°E and 180°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 30 (code 20930).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_177E = 'urn:ogc:def:crs:EPSG::21030';

    /**
     * GSK-2011 / Gauss-Kruger CM 177W
     * Extent: Russia - onshore between 180°E and 174°W
     * Truncated form of GSK-2011 / Gauss-Kruger zone 31 (code 20931).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_177W = 'urn:ogc:def:crs:EPSG::21031';

    /**
     * GSK-2011 / Gauss-Kruger CM 21E
     * Extent: Russia - onshore west of 24°E - Kaliningrad
     * Truncated form of GSK-2011 / Gauss-Kruger zone 4 (code 20904).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_21E = 'urn:ogc:def:crs:EPSG::21004';

    /**
     * GSK-2011 / Gauss-Kruger CM 27E
     * Extent: Russia - onshore between 24°E and 30°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 5 (code 20905).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_27E = 'urn:ogc:def:crs:EPSG::21005';

    /**
     * GSK-2011 / Gauss-Kruger CM 33E
     * Extent: Russia - onshore between 30°E and 36°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 6 (code 20906).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_33E = 'urn:ogc:def:crs:EPSG::21006';

    /**
     * GSK-2011 / Gauss-Kruger CM 39E
     * Extent: Russia - onshore between 36°E and 42°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 7 (code 20907).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_39E = 'urn:ogc:def:crs:EPSG::21007';

    /**
     * GSK-2011 / Gauss-Kruger CM 45E
     * Extent: Russia - onshore between 42°E and 48°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 8 (code 20908).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_45E = 'urn:ogc:def:crs:EPSG::21008';

    /**
     * GSK-2011 / Gauss-Kruger CM 51E
     * Extent: Russia - onshore between 48°E and 54°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 9 (code 20909).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_51E = 'urn:ogc:def:crs:EPSG::21009';

    /**
     * GSK-2011 / Gauss-Kruger CM 57E
     * Extent: Russia - onshore between 54°E and 60°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 10 (code 20910).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_57E = 'urn:ogc:def:crs:EPSG::21010';

    /**
     * GSK-2011 / Gauss-Kruger CM 63E
     * Extent: Russia - onshore between 60°E and 66°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 11 (code 20911).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_63E = 'urn:ogc:def:crs:EPSG::21011';

    /**
     * GSK-2011 / Gauss-Kruger CM 69E
     * Extent: Russia - onshore between 66°E and 72°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 12 (code 20912).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_69E = 'urn:ogc:def:crs:EPSG::21012';

    /**
     * GSK-2011 / Gauss-Kruger CM 75E
     * Extent: Russia - onshore between 72°E and 78°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 13 (code 20913).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_75E = 'urn:ogc:def:crs:EPSG::21013';

    /**
     * GSK-2011 / Gauss-Kruger CM 81E
     * Extent: Russia - onshore between 78°E and 84°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 14 (code 20914).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_81E = 'urn:ogc:def:crs:EPSG::21014';

    /**
     * GSK-2011 / Gauss-Kruger CM 87E
     * Extent: Russia - onshore between 84°E and 90°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 15 (code 20915).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_87E = 'urn:ogc:def:crs:EPSG::21015';

    /**
     * GSK-2011 / Gauss-Kruger CM 93E
     * Extent: Russia - onshore between 90°E and 96°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 16 (code 20916).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_93E = 'urn:ogc:def:crs:EPSG::21016';

    /**
     * GSK-2011 / Gauss-Kruger CM 99E
     * Extent: Russia - onshore between 96°E and 102°E
     * Truncated form of GSK-2011 / Gauss-Kruger zone 17 (code 20917).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_CM_99E = 'urn:ogc:def:crs:EPSG::21017';

    /**
     * GSK-2011 / Gauss-Kruger zone 10
     * Extent: Russia - onshore between 54°E and 60°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 57E (code
     * 21010).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_10 = 'urn:ogc:def:crs:EPSG::20910';

    /**
     * GSK-2011 / Gauss-Kruger zone 11
     * Extent: Russia - onshore between 60°E and 66°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 63E (code
     * 21011).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_11 = 'urn:ogc:def:crs:EPSG::20911';

    /**
     * GSK-2011 / Gauss-Kruger zone 12
     * Extent: Russia - onshore between 66°E and 72°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 69E (code
     * 21012).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_12 = 'urn:ogc:def:crs:EPSG::20912';

    /**
     * GSK-2011 / Gauss-Kruger zone 13
     * Extent: Russia - onshore between 72°E and 78°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 75E (code
     * 21013).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_13 = 'urn:ogc:def:crs:EPSG::20913';

    /**
     * GSK-2011 / Gauss-Kruger zone 14
     * Extent: Russia - onshore between 78°E and 84°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 81E (code
     * 21014).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_14 = 'urn:ogc:def:crs:EPSG::20914';

    /**
     * GSK-2011 / Gauss-Kruger zone 15
     * Extent: Russia - onshore between 84°E and 90°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 87E (code
     * 21015).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_15 = 'urn:ogc:def:crs:EPSG::20915';

    /**
     * GSK-2011 / Gauss-Kruger zone 16
     * Extent: Russia - onshore between 90°E and 96°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 93E (code
     * 21016).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_16 = 'urn:ogc:def:crs:EPSG::20916';

    /**
     * GSK-2011 / Gauss-Kruger zone 17
     * Extent: Russia - onshore between 96°E and 102°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 99E (code
     * 21017).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_17 = 'urn:ogc:def:crs:EPSG::20917';

    /**
     * GSK-2011 / Gauss-Kruger zone 18
     * Extent: Russia - onshore between 102°E and 108°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 105E (code
     * 21018).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_18 = 'urn:ogc:def:crs:EPSG::20918';

    /**
     * GSK-2011 / Gauss-Kruger zone 19
     * Extent: Russia - onshore between 108°E and 114°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 111E (code
     * 21019).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_19 = 'urn:ogc:def:crs:EPSG::20919';

    /**
     * GSK-2011 / Gauss-Kruger zone 20
     * Extent: Russia - onshore between 114°E and 120°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 117E (code
     * 21020).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_20 = 'urn:ogc:def:crs:EPSG::20920';

    /**
     * GSK-2011 / Gauss-Kruger zone 21
     * Extent: Russia - onshore between 120°E and 126°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 123E (code
     * 21021).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_21 = 'urn:ogc:def:crs:EPSG::20921';

    /**
     * GSK-2011 / Gauss-Kruger zone 22
     * Extent: Russia - onshore between 126°E and 132°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 129E (code
     * 21022).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_22 = 'urn:ogc:def:crs:EPSG::20922';

    /**
     * GSK-2011 / Gauss-Kruger zone 23
     * Extent: Russia - onshore between 132°E and 138°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 135E (code
     * 21023).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_23 = 'urn:ogc:def:crs:EPSG::20923';

    /**
     * GSK-2011 / Gauss-Kruger zone 24
     * Extent: Russia - onshore between 138°E and 144°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 141E (code
     * 21024).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_24 = 'urn:ogc:def:crs:EPSG::20924';

    /**
     * GSK-2011 / Gauss-Kruger zone 25
     * Extent: Russia - onshore between 144°E and 150°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 147E (code
     * 21025).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_25 = 'urn:ogc:def:crs:EPSG::20925';

    /**
     * GSK-2011 / Gauss-Kruger zone 26
     * Extent: Russia - onshore between 150°E and 156°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 153E (code
     * 21026).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_26 = 'urn:ogc:def:crs:EPSG::20926';

    /**
     * GSK-2011 / Gauss-Kruger zone 27
     * Extent: Russia - onshore between 156°E and 162°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 159E (code
     * 21027).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_27 = 'urn:ogc:def:crs:EPSG::20927';

    /**
     * GSK-2011 / Gauss-Kruger zone 28
     * Extent: Russia - onshore between 162°E and 168°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 165E (code
     * 21028).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_28 = 'urn:ogc:def:crs:EPSG::20928';

    /**
     * GSK-2011 / Gauss-Kruger zone 29
     * Extent: Russia - onshore between 168°E and 174°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 171E (code
     * 21029).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_29 = 'urn:ogc:def:crs:EPSG::20929';

    /**
     * GSK-2011 / Gauss-Kruger zone 30
     * Extent: Russia - onshore between 174°E and 180°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 177E (code
     * 21030).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_30 = 'urn:ogc:def:crs:EPSG::20930';

    /**
     * GSK-2011 / Gauss-Kruger zone 31
     * Extent: Russia - onshore between 180°E and 174°W
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 177W (code
     * 21031).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_31 = 'urn:ogc:def:crs:EPSG::20931';

    /**
     * GSK-2011 / Gauss-Kruger zone 32
     * Extent: Russia - onshore east of 174°W
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 171W (code
     * 21032).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_32 = 'urn:ogc:def:crs:EPSG::20932';

    /**
     * GSK-2011 / Gauss-Kruger zone 4
     * Extent: Russia - onshore west of 24°E - Kaliningrad
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 21E (code
     * 21004).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_4 = 'urn:ogc:def:crs:EPSG::20904';

    /**
     * GSK-2011 / Gauss-Kruger zone 5
     * Extent: Russia - onshore between 24°E and 30°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 27E (code
     * 21005).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_5 = 'urn:ogc:def:crs:EPSG::20905';

    /**
     * GSK-2011 / Gauss-Kruger zone 6
     * Extent: Russia - onshore between 30°E and 36°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 33E (code
     * 21006).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_6 = 'urn:ogc:def:crs:EPSG::20906';

    /**
     * GSK-2011 / Gauss-Kruger zone 7
     * Extent: Russia - onshore between 36°E and 42°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 39E (code
     * 21007).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_7 = 'urn:ogc:def:crs:EPSG::20907';

    /**
     * GSK-2011 / Gauss-Kruger zone 8
     * Extent: Russia - onshore between 42°E and 48°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 45E (code
     * 21008).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_8 = 'urn:ogc:def:crs:EPSG::20908';

    /**
     * GSK-2011 / Gauss-Kruger zone 9
     * Extent: Russia - onshore between 48°E and 54°E
     * Effective from 2021-01-01. Also found with truncated false easting - see GSK-2011 / Gauss-Kruger CM 51E (code
     * 21009).
     */
    public const EPSG_GSK_2011_GAUSS_KRUGER_ZONE_9 = 'urn:ogc:def:crs:EPSG::20909';

    /**
     * GSK-2011 / GSK 3GK CM 102E
     * Extent: Russia - onshore between 100°30'E and 103°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 34 (code 21234). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_102E = 'urn:ogc:def:crs:EPSG::21334';

    /**
     * GSK-2011 / GSK 3GK CM 105E
     * Extent: Russia - onshore between 103°30'E and 106°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 35 (code 21235). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_105E = 'urn:ogc:def:crs:EPSG::21335';

    /**
     * GSK-2011 / GSK 3GK CM 108E
     * Extent: Russia - onshore between 106°30'E and 109°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 36 (code 21226). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_108E = 'urn:ogc:def:crs:EPSG::21336';

    /**
     * GSK-2011 / GSK 3GK CM 111E
     * Extent: Russia - onshore between 109°30'E and 112°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 37 (code 21237). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_111E = 'urn:ogc:def:crs:EPSG::21337';

    /**
     * GSK-2011 / GSK 3GK CM 114E
     * Extent: Russia - onshore between 112°30'E and 115°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 38 (code 21238). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_114E = 'urn:ogc:def:crs:EPSG::21338';

    /**
     * GSK-2011 / GSK 3GK CM 117E
     * Extent: Russia - onshore between 115°30'E and 118°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 39 (code 21239). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_117E = 'urn:ogc:def:crs:EPSG::21339';

    /**
     * GSK-2011 / GSK 3GK CM 120E
     * Extent: Russia - onshore between 118°30'E and 121°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 40 (code 21240). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_120E = 'urn:ogc:def:crs:EPSG::21340';

    /**
     * GSK-2011 / GSK 3GK CM 123E
     * Extent: Russia - onshore between 121°30'E and 124°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 41 (code 21241). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_123E = 'urn:ogc:def:crs:EPSG::21341';

    /**
     * GSK-2011 / GSK 3GK CM 126E
     * Extent: Russia - onshore between 124°30'E and 127°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 42 (code 21242). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_126E = 'urn:ogc:def:crs:EPSG::21342';

    /**
     * GSK-2011 / GSK 3GK CM 129E
     * Extent: Russia - onshore between 127°30'E and 130°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 43 (code 21243). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_129E = 'urn:ogc:def:crs:EPSG::21343';

    /**
     * GSK-2011 / GSK 3GK CM 132E
     * Extent: Russia - onshore between 130°30'E and 133°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 44 (code 21244). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_132E = 'urn:ogc:def:crs:EPSG::21344';

    /**
     * GSK-2011 / GSK 3GK CM 135E
     * Extent: Russia - onshore between 133°30'E and 136°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 45 (code 21245). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_135E = 'urn:ogc:def:crs:EPSG::21345';

    /**
     * GSK-2011 / GSK 3GK CM 138E
     * Extent: Russia - onshore between 136°30'E and 139°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 46 (code 21246). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_138E = 'urn:ogc:def:crs:EPSG::21346';

    /**
     * GSK-2011 / GSK 3GK CM 141E
     * Extent: Russia - onshore between 139°30'E and 142°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 47 (code 21247). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_141E = 'urn:ogc:def:crs:EPSG::21347';

    /**
     * GSK-2011 / GSK 3GK CM 144E
     * Extent: Russia - onshore between 142°30'E and 145°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 48 (code 21248). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_144E = 'urn:ogc:def:crs:EPSG::21348';

    /**
     * GSK-2011 / GSK 3GK CM 147E
     * Extent: Russia - onshore between 145°30'E and 148°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 49 (code 21249). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_147E = 'urn:ogc:def:crs:EPSG::21349';

    /**
     * GSK-2011 / GSK 3GK CM 150E
     * Extent: Russia - onshore between 148°30'E and 151°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 50 (code 21250). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_150E = 'urn:ogc:def:crs:EPSG::21350';

    /**
     * GSK-2011 / GSK 3GK CM 153E
     * Extent: Russia - onshore between 151°30'E and 154°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 51 (code 21251). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_153E = 'urn:ogc:def:crs:EPSG::21351';

    /**
     * GSK-2011 / GSK 3GK CM 156E
     * Extent: Russia - onshore between 154°30'E and 157°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 52 (code 21252). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_156E = 'urn:ogc:def:crs:EPSG::21352';

    /**
     * GSK-2011 / GSK 3GK CM 159E
     * Extent: Russia - onshore between 157°30'E and 160°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 53 (code 21253). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_159E = 'urn:ogc:def:crs:EPSG::21353';

    /**
     * GSK-2011 / GSK 3GK CM 162E
     * Extent: Russia - onshore between 160°30'E and 163°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 54 (code 21254). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_162E = 'urn:ogc:def:crs:EPSG::21354';

    /**
     * GSK-2011 / GSK 3GK CM 165E
     * Extent: Russia - onshore between 163°30'E and 166°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 55 (code 21255). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_165E = 'urn:ogc:def:crs:EPSG::21355';

    /**
     * GSK-2011 / GSK 3GK CM 168E
     * Extent: Russia - onshore between 166°30'E and 169°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 56 (code 21256). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_168E = 'urn:ogc:def:crs:EPSG::21356';

    /**
     * GSK-2011 / GSK 3GK CM 168W
     * Extent: Russia - onshore between 169°30'W and 166°30'W
     * Truncated form of GSK-2011 / GSK 3GK zone 64 (code 21264). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_168W = 'urn:ogc:def:crs:EPSG::21364';

    /**
     * GSK-2011 / GSK 3GK CM 171E
     * Extent: Russia - onshore between 169°30'E and 172°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 57 (code 21257). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_171E = 'urn:ogc:def:crs:EPSG::21357';

    /**
     * GSK-2011 / GSK 3GK CM 171W
     * Extent: Russia - onshore between 172°30'W and 169°30'W
     * Truncated form of GSK-2011 / GSK 3GK zone 63 (code 21263). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_171W = 'urn:ogc:def:crs:EPSG::21363';

    /**
     * GSK-2011 / GSK 3GK CM 174E
     * Extent: Russia - onshore between 172°30'E and 175°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 58 (code 21258). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_174E = 'urn:ogc:def:crs:EPSG::21358';

    /**
     * GSK-2011 / GSK 3GK CM 174W
     * Extent: Russia - onshore between 175°30'W and 172°30'W
     * Truncated form of GSK-2011 / GSK 3GK zone 62 (code 21262). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_174W = 'urn:ogc:def:crs:EPSG::21362';

    /**
     * GSK-2011 / GSK 3GK CM 177E
     * Extent: Russia - onshore between 175°30'E and 178°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 59 (code 21259). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_177E = 'urn:ogc:def:crs:EPSG::21359';

    /**
     * GSK-2011 / GSK 3GK CM 177W
     * Extent: Russia - onshore between 178°30'W and 175°30'W
     * Truncated form of GSK-2011 / GSK 3GK zone 61 (code 21261). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_177W = 'urn:ogc:def:crs:EPSG::21361';

    /**
     * GSK-2011 / GSK 3GK CM 180E
     * Extent: Russia - onshore between 178°30'E and 178°30'W
     * Truncated form of GSK-2011 / GSK 3GK zone 60 (code 21260). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_180E = 'urn:ogc:def:crs:EPSG::21360';

    /**
     * GSK-2011 / GSK 3GK CM 21E
     * Extent: Russia - Kaliningrad - onshore between 19°30'E and 22°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 7 (code 21207). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_21E = 'urn:ogc:def:crs:EPSG::21307';

    /**
     * GSK-2011 / GSK 3GK CM 24E
     * Extent: Russia - onshore between 22°30'E and 25°30'E - Kaliningrad
     * Truncated form of GSK-2011 / GSK 3GK zone 8 (code 21208). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_24E = 'urn:ogc:def:crs:EPSG::21308';

    /**
     * GSK-2011 / GSK 3GK CM 27E
     * Extent: Russia - onshore between 25°30'E and 28°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 9 (code 21209). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_27E = 'urn:ogc:def:crs:EPSG::21309';

    /**
     * GSK-2011 / GSK 3GK CM 30E
     * Extent: Russia - onshore between 28°30'E and 31°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 10 (code 21210). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_30E = 'urn:ogc:def:crs:EPSG::21310';

    /**
     * GSK-2011 / GSK 3GK CM 33E
     * Extent: Russia - onshore between 31°30'E and 34°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 11 (code 21211). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_33E = 'urn:ogc:def:crs:EPSG::21311';

    /**
     * GSK-2011 / GSK 3GK CM 36E
     * Extent: Russia - onshore between 34°30'E and 37°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 12 (code 21212). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_36E = 'urn:ogc:def:crs:EPSG::21312';

    /**
     * GSK-2011 / GSK 3GK CM 39E
     * Extent: Russia - onshore between 37°30'E and 40°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 13 (code 21213). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_39E = 'urn:ogc:def:crs:EPSG::21313';

    /**
     * GSK-2011 / GSK 3GK CM 42E
     * Extent: Russia - onshore between 40°30'E and 43°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 14 (code 21214). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_42E = 'urn:ogc:def:crs:EPSG::21314';

    /**
     * GSK-2011 / GSK 3GK CM 45E
     * Extent: Russia - onshore between 43°30'E and 46°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 15 (code 21215). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_45E = 'urn:ogc:def:crs:EPSG::21315';

    /**
     * GSK-2011 / GSK 3GK CM 48E
     * Extent: Russia - onshore between 46°30'E and 49°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 16 (code 21216). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_48E = 'urn:ogc:def:crs:EPSG::21316';

    /**
     * GSK-2011 / GSK 3GK CM 51E
     * Extent: Russia - onshore between 49°30'E and 52°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 17 (code 21217). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_51E = 'urn:ogc:def:crs:EPSG::21317';

    /**
     * GSK-2011 / GSK 3GK CM 54E
     * Extent: Russia - onshore between 52°30'E and 55°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 18 (code 21218). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_54E = 'urn:ogc:def:crs:EPSG::21318';

    /**
     * GSK-2011 / GSK 3GK CM 57E
     * Extent: Russia - onshore between 55°30'E and 58°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 19 (code 21219). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_57E = 'urn:ogc:def:crs:EPSG::21319';

    /**
     * GSK-2011 / GSK 3GK CM 60E
     * Extent: Russia - onshore between 58°30'E and 61°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 20 (code 21220). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_60E = 'urn:ogc:def:crs:EPSG::21320';

    /**
     * GSK-2011 / GSK 3GK CM 63E
     * Extent: Russia - onshore between 61°30'E and 64°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 21 (code 21221). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_63E = 'urn:ogc:def:crs:EPSG::21321';

    /**
     * GSK-2011 / GSK 3GK CM 66E
     * Extent: Russia - onshore between 64°30'E and 67°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 22 (code 21222). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_66E = 'urn:ogc:def:crs:EPSG::21322';

    /**
     * GSK-2011 / GSK 3GK CM 69E
     * Extent: Russia - onshore between 67°30'E and 70°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 23 (code 21223). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_69E = 'urn:ogc:def:crs:EPSG::21323';

    /**
     * GSK-2011 / GSK 3GK CM 72E
     * Extent: Russia - onshore between 70°30'E and 73°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 24 (code 21224). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_72E = 'urn:ogc:def:crs:EPSG::21324';

    /**
     * GSK-2011 / GSK 3GK CM 75E
     * Extent: Russia - onshore between 73°30'E and 76°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 25 (code 21225). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_75E = 'urn:ogc:def:crs:EPSG::21325';

    /**
     * GSK-2011 / GSK 3GK CM 78E
     * Extent: Russia - onshore between 76°30'E and 79°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 26 (code 21226). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_78E = 'urn:ogc:def:crs:EPSG::21326';

    /**
     * GSK-2011 / GSK 3GK CM 81E
     * Extent: Russia - onshore between 79°30'E and 82°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 27 (code 21227). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_81E = 'urn:ogc:def:crs:EPSG::21327';

    /**
     * GSK-2011 / GSK 3GK CM 84E
     * Extent: Russia - onshore between 82°30'E and 85°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 28 (code 21228). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_84E = 'urn:ogc:def:crs:EPSG::21328';

    /**
     * GSK-2011 / GSK 3GK CM 87E
     * Extent: Russia - onshore between 85°30'E and 88°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 29 (code 21229). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_87E = 'urn:ogc:def:crs:EPSG::21329';

    /**
     * GSK-2011 / GSK 3GK CM 90E
     * Extent: Russia - onshore between 88°30'E and 91°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 30 (code 21230). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_90E = 'urn:ogc:def:crs:EPSG::21330';

    /**
     * GSK-2011 / GSK 3GK CM 93E
     * Extent: Russia - onshore between 91°30'E and 94°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 31 (code 21231). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_93E = 'urn:ogc:def:crs:EPSG::21331';

    /**
     * GSK-2011 / GSK 3GK CM 96E
     * Extent: Russia - onshore between 94°30'E and 97°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 32 (code 21232). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_96E = 'urn:ogc:def:crs:EPSG::21332';

    /**
     * GSK-2011 / GSK 3GK CM 99E
     * Extent: Russia - onshore between 97°30'E and 100°30'E
     * Truncated form of GSK-2011 / GSK 3GK zone 33 (code 21233). Replaces Pulkovo-based CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_CM_99E = 'urn:ogc:def:crs:EPSG::21333';

    /**
     * GSK-2011 / GSK 3GK zone 10
     * Extent: Russia - onshore between 28°30'E and 31°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 30E (code 21310). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_10 = 'urn:ogc:def:crs:EPSG::21210';

    /**
     * GSK-2011 / GSK 3GK zone 11
     * Extent: Russia - onshore between 31°30'E and 34°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 33E (code 21311). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_11 = 'urn:ogc:def:crs:EPSG::21211';

    /**
     * GSK-2011 / GSK 3GK zone 12
     * Extent: Russia - onshore between 34°30'E and 37°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 36E (code 21312). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_12 = 'urn:ogc:def:crs:EPSG::21212';

    /**
     * GSK-2011 / GSK 3GK zone 13
     * Extent: Russia - onshore between 37°30'E and 40°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 39E (code 21313). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_13 = 'urn:ogc:def:crs:EPSG::21213';

    /**
     * GSK-2011 / GSK 3GK zone 14
     * Extent: Russia - onshore between 40°30'E and 43°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 42E (code 21314). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_14 = 'urn:ogc:def:crs:EPSG::21214';

    /**
     * GSK-2011 / GSK 3GK zone 15
     * Extent: Russia - onshore between 43°30'E and 46°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 45E (code 21315). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_15 = 'urn:ogc:def:crs:EPSG::21215';

    /**
     * GSK-2011 / GSK 3GK zone 16
     * Extent: Russia - onshore between 46°30'E and 49°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 48E (code 21316). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_16 = 'urn:ogc:def:crs:EPSG::21216';

    /**
     * GSK-2011 / GSK 3GK zone 17
     * Extent: Russia - onshore between 49°30'E and 52°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 51E (code 21317). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_17 = 'urn:ogc:def:crs:EPSG::21217';

    /**
     * GSK-2011 / GSK 3GK zone 18
     * Extent: Russia - onshore between 52°30'E and 55°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 54E (code 21318). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_18 = 'urn:ogc:def:crs:EPSG::21218';

    /**
     * GSK-2011 / GSK 3GK zone 19
     * Extent: Russia - onshore between 55°30'E and 58°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 57E (code 21319). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_19 = 'urn:ogc:def:crs:EPSG::21219';

    /**
     * GSK-2011 / GSK 3GK zone 20
     * Extent: Russia - onshore between 58°30'E and 61°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 60E (code 21320). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_20 = 'urn:ogc:def:crs:EPSG::21220';

    /**
     * GSK-2011 / GSK 3GK zone 21
     * Extent: Russia - onshore between 61°30'E and 64°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 63E (code 21321). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_21 = 'urn:ogc:def:crs:EPSG::21221';

    /**
     * GSK-2011 / GSK 3GK zone 22
     * Extent: Russia - onshore between 64°30'E and 67°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 66E (code 21322). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_22 = 'urn:ogc:def:crs:EPSG::21222';

    /**
     * GSK-2011 / GSK 3GK zone 23
     * Extent: Russia - onshore between 67°30'E and 70°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 69E (code 21323). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_23 = 'urn:ogc:def:crs:EPSG::21223';

    /**
     * GSK-2011 / GSK 3GK zone 24
     * Extent: Russia - onshore between 70°30'E and 73°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 72E (code 21324). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_24 = 'urn:ogc:def:crs:EPSG::21224';

    /**
     * GSK-2011 / GSK 3GK zone 25
     * Extent: Russia - onshore between 73°30'E and 76°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 75E (code 21325). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_25 = 'urn:ogc:def:crs:EPSG::21225';

    /**
     * GSK-2011 / GSK 3GK zone 26
     * Extent: Russia - onshore between 76°30'E and 79°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 78E (code 21326). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_26 = 'urn:ogc:def:crs:EPSG::21226';

    /**
     * GSK-2011 / GSK 3GK zone 27
     * Extent: Russia - onshore between 79°30'E and 82°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 81E (code 21327). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_27 = 'urn:ogc:def:crs:EPSG::21227';

    /**
     * GSK-2011 / GSK 3GK zone 28
     * Extent: Russia - onshore between 82°30'E and 85°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 84E (code 21328). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_28 = 'urn:ogc:def:crs:EPSG::21228';

    /**
     * GSK-2011 / GSK 3GK zone 29
     * Extent: Russia - onshore between 85°30'E and 88°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 87E (code 21329). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_29 = 'urn:ogc:def:crs:EPSG::21229';

    /**
     * GSK-2011 / GSK 3GK zone 30
     * Extent: Russia - onshore between 88°30'E and 91°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 90E (code 21330). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_30 = 'urn:ogc:def:crs:EPSG::21230';

    /**
     * GSK-2011 / GSK 3GK zone 31
     * Extent: Russia - onshore between 91°30'E and 94°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 93E (code 21331). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_31 = 'urn:ogc:def:crs:EPSG::21231';

    /**
     * GSK-2011 / GSK 3GK zone 32
     * Extent: Russia - onshore between 94°30'E and 97°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 96E (code 21332). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_32 = 'urn:ogc:def:crs:EPSG::21232';

    /**
     * GSK-2011 / GSK 3GK zone 33
     * Extent: Russia - onshore between 97°30'E and 100°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 99E (code 21333). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_33 = 'urn:ogc:def:crs:EPSG::21233';

    /**
     * GSK-2011 / GSK 3GK zone 34
     * Extent: Russia - onshore between 100°30'E and 103°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 102E (code 21334). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_34 = 'urn:ogc:def:crs:EPSG::21234';

    /**
     * GSK-2011 / GSK 3GK zone 35
     * Extent: Russia - onshore between 103°30'E and 106°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 105E (code 21335). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_35 = 'urn:ogc:def:crs:EPSG::21235';

    /**
     * GSK-2011 / GSK 3GK zone 36
     * Extent: Russia - onshore between 106°30'E and 109°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 108E (code 21336). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_36 = 'urn:ogc:def:crs:EPSG::21236';

    /**
     * GSK-2011 / GSK 3GK zone 37
     * Extent: Russia - onshore between 109°30'E and 112°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 111E (code 21337). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_37 = 'urn:ogc:def:crs:EPSG::21237';

    /**
     * GSK-2011 / GSK 3GK zone 38
     * Extent: Russia - onshore between 112°30'E and 115°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 114E (code 21338). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_38 = 'urn:ogc:def:crs:EPSG::21238';

    /**
     * GSK-2011 / GSK 3GK zone 39
     * Extent: Russia - onshore between 115°30'E and 118°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 117E (code 21339). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_39 = 'urn:ogc:def:crs:EPSG::21239';

    /**
     * GSK-2011 / GSK 3GK zone 40
     * Extent: Russia - onshore between 118°30'E and 121°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 120E (code 21340). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_40 = 'urn:ogc:def:crs:EPSG::21240';

    /**
     * GSK-2011 / GSK 3GK zone 41
     * Extent: Russia - onshore between 121°30'E and 124°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 123E (code 21341). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_41 = 'urn:ogc:def:crs:EPSG::21241';

    /**
     * GSK-2011 / GSK 3GK zone 42
     * Extent: Russia - onshore between 124°30'E and 127°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 126E (code 21342). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_42 = 'urn:ogc:def:crs:EPSG::21242';

    /**
     * GSK-2011 / GSK 3GK zone 43
     * Extent: Russia - onshore between 127°30'E and 130°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 129E (code 21343). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_43 = 'urn:ogc:def:crs:EPSG::21243';

    /**
     * GSK-2011 / GSK 3GK zone 44
     * Extent: Russia - onshore between 130°30'E and 133°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 132E (code 21344). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_44 = 'urn:ogc:def:crs:EPSG::21244';

    /**
     * GSK-2011 / GSK 3GK zone 45
     * Extent: Russia - onshore between 133°30'E and 136°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 135E (code 21345). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_45 = 'urn:ogc:def:crs:EPSG::21245';

    /**
     * GSK-2011 / GSK 3GK zone 46
     * Extent: Russia - onshore between 136°30'E and 139°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 138E (code 21346). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_46 = 'urn:ogc:def:crs:EPSG::21246';

    /**
     * GSK-2011 / GSK 3GK zone 47
     * Extent: Russia - onshore between 139°30'E and 142°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 141E (code 21347). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_47 = 'urn:ogc:def:crs:EPSG::21247';

    /**
     * GSK-2011 / GSK 3GK zone 48
     * Extent: Russia - onshore between 142°30'E and 145°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 144E (code 21348). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_48 = 'urn:ogc:def:crs:EPSG::21248';

    /**
     * GSK-2011 / GSK 3GK zone 49
     * Extent: Russia - onshore between 145°30'E and 148°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 147E (code 21349). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_49 = 'urn:ogc:def:crs:EPSG::21249';

    /**
     * GSK-2011 / GSK 3GK zone 50
     * Extent: Russia - onshore between 148°30'E and 151°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 150E (code 21350). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_50 = 'urn:ogc:def:crs:EPSG::21250';

    /**
     * GSK-2011 / GSK 3GK zone 51
     * Extent: Russia - onshore between 151°30'E and 154°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 153E (code 21351). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_51 = 'urn:ogc:def:crs:EPSG::21251';

    /**
     * GSK-2011 / GSK 3GK zone 52
     * Extent: Russia - onshore between 154°30'E and 157°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 156E (code 21352). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_52 = 'urn:ogc:def:crs:EPSG::21252';

    /**
     * GSK-2011 / GSK 3GK zone 53
     * Extent: Russia - onshore between 157°30'E and 160°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 159E (code 21353). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_53 = 'urn:ogc:def:crs:EPSG::21253';

    /**
     * GSK-2011 / GSK 3GK zone 54
     * Extent: Russia - onshore between 160°30'E and 163°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 162E (code 21354). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_54 = 'urn:ogc:def:crs:EPSG::21254';

    /**
     * GSK-2011 / GSK 3GK zone 55
     * Extent: Russia - onshore between 163°30'E and 166°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 165E (code 21355). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_55 = 'urn:ogc:def:crs:EPSG::21255';

    /**
     * GSK-2011 / GSK 3GK zone 56
     * Extent: Russia - onshore between 166°30'E and 169°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 168E (code 21356). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_56 = 'urn:ogc:def:crs:EPSG::21256';

    /**
     * GSK-2011 / GSK 3GK zone 57
     * Extent: Russia - onshore between 169°30'E and 172°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 171E (code 21357). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_57 = 'urn:ogc:def:crs:EPSG::21257';

    /**
     * GSK-2011 / GSK 3GK zone 58
     * Extent: Russia - onshore between 172°30'E and 175°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 174E (code 21358). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_58 = 'urn:ogc:def:crs:EPSG::21258';

    /**
     * GSK-2011 / GSK 3GK zone 59
     * Extent: Russia - onshore between 175°30'E and 178°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 177E (code 21359). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_59 = 'urn:ogc:def:crs:EPSG::21259';

    /**
     * GSK-2011 / GSK 3GK zone 60
     * Extent: Russia - onshore between 178°30'E and 178°30'W
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 180E (code 21360). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_60 = 'urn:ogc:def:crs:EPSG::21260';

    /**
     * GSK-2011 / GSK 3GK zone 61
     * Extent: Russia - onshore between 178°30'W and 175°30'W
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 177W (code 21361). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_61 = 'urn:ogc:def:crs:EPSG::21261';

    /**
     * GSK-2011 / GSK 3GK zone 62
     * Extent: Russia - onshore between 175°30'W and 172°30'W
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 174W (code 21362). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_62 = 'urn:ogc:def:crs:EPSG::21262';

    /**
     * GSK-2011 / GSK 3GK zone 63
     * Extent: Russia - onshore between 172°30'W and 169°30'W
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 171W (code 21363). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_63 = 'urn:ogc:def:crs:EPSG::21263';

    /**
     * GSK-2011 / GSK 3GK zone 64
     * Extent: Russia - onshore between 169°30'W and 166°30'W
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 168W (code 21364). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_64 = 'urn:ogc:def:crs:EPSG::21264';

    /**
     * GSK-2011 / GSK 3GK zone 7
     * Extent: Russia - Kaliningrad - onshore between 19°30'E and 22°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 21E (code 21307). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_7 = 'urn:ogc:def:crs:EPSG::21207';

    /**
     * GSK-2011 / GSK 3GK zone 8
     * Extent: Russia - onshore between 22°30'E and 25°30'E - Kaliningrad
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 24E (code 21308). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_8 = 'urn:ogc:def:crs:EPSG::21208';

    /**
     * GSK-2011 / GSK 3GK zone 9
     * Extent: Russia - onshore between 25°30'E and 28°30'E
     * Also found with truncated false easting - see GSK-2011 / GSK 3GK CM 27E (code 21309). Replaces Pulkovo-based
     * CRSs from 2021-01-01.
     */
    public const EPSG_GSK_2011_GSK_3GK_ZONE_9 = 'urn:ogc:def:crs:EPSG::21209';

    /**
     * GS reconstruction east-orientated
     * Extent: Denmark - onshore Jutland, Funen, Zealand and Lolland
     * Reconstruction emulating the historic Generalstabens System CRS but with axis direction flip: W (GS) = E (GS
     * e-o) * -1, N (GS) = N (GS e-o). Reconstructed through CT ETRS89 to GS-IRF (1) with map projection GS LCC (codes
     * 10259 and 10257).
     */
    public const EPSG_GS_RECONSTRUCTION_EAST_ORIENTATED = 'urn:ogc:def:crs:EPSG::10258';

    /**
     * Guadeloupe 1948 / UTM zone 20N
     * Extent: Guadeloupe - onshore - Basse-Terre, Grande-Terre, La Desirade, Marie-Galante, Les Saintes
     * Replaced by RRAF 1991 / UTM zone 20N (CRS code 4559).
     */
    public const EPSG_GUADELOUPE_1948_UTM_ZONE_20N = 'urn:ogc:def:crs:EPSG::2970';

    /**
     * Guam 1963 / Guam SPCS
     * Extent: Guam - onshore
     * Replaced by NAD83(HARN) / Guam Map Grid (CRS code 4414) from 1995.
     */
    public const EPSG_GUAM_1963_GUAM_SPCS = 'urn:ogc:def:crs:EPSG::3993';

    /**
     * Guam 1963 / Yap Islands
     * Extent: Federated States of Micronesia - Yap Islands.
     */
    public const EPSG_GUAM_1963_YAP_ISLANDS = 'urn:ogc:def:crs:EPSG::3295';

    /**
     * Gulshan 303 / Bangladesh Transverse Mercator
     * Extent: Bangladesh - onshore
     * See Gulshan 303 / TM 90 NE (CRS code 3106) for topographic mapping and offshore oil and gas activities.
     */
    public const EPSG_GULSHAN_303_BANGLADESH_TRANSVERSE_MERCATOR = 'urn:ogc:def:crs:EPSG::9678';

    /**
     * Gulshan 303 / TM 90 NE
     * Extent: Bangladesh - onshore, Bangladesh
     * Used by Survey of Bangladesh from 1995 to 2009, after which replaced by WGS 84 / TM 90 NE (CRS code 9680). See
     * Gulshan 303 / BTM (code 9678) for other uses including water resource management.
     */
    public const EPSG_GULSHAN_303_TM_90_NE = 'urn:ogc:def:crs:EPSG::3106';

    /**
     * Gusterberg Grid (Ferro)
     * Extent: Austria - Upper Austria and Salzburg provinces. Czechia - Bohemia.
     */
    public const EPSG_GUSTERBERG_GRID_FERRO = 'urn:ogc:def:crs:EPSG::8044';

    /**
     * GWPBS22 Grid
     * Extent: UK - on or related to the rail route from London (Paddington) to Swansea
     * Defined through transformation ETRS89-GBR [OSNet v2009] to GWPBS22-IRF (1) (code 10210) and map projection
     * GW22-LCC (code 10211). Emulates the GWPBS22 Snake projection applied to ETRS89 as realized through OSNet v2009.
     * Replaces GWPBS09. Adjoined by GWWAB22 and GWWWA22.
     */
    public const EPSG_GWPBS22_GRID = 'urn:ogc:def:crs:EPSG::10212';

    /**
     * GWWAB22 Grid
     * Extent: UK - on or related to the rail routes around Cardiff and the valleys
     * Defined through transformation ETRS89-GBR [OSNet v2009] to GWWAB22-IRF (1) (code 10215) and map projection
     * GW22-LCC (code 10211). Emulates the GWWAB22 Snake projection applied to ETRS89 as realized through OSNet v2009.
     * Replaces WABCVL18. Adjoins the GWPBS22 Grid.
     */
    public const EPSG_GWWAB22_GRID = 'urn:ogc:def:crs:EPSG::10217';

    /**
     * GWWWA22 Grid
     * Extent: UK - on or related to the rail routes from Swansea to Pembroke Dock, Milford Haven and Fishguard
     * Defined through transformation ETRS89-GBR [OSNet v2009] to GWWWA22-IRF (1) (code 10220) and map projection
     * GW-LCC22 (code 10211). Emulates the GWWWA22 Snake projection applied to ETRS89 as realized through OSNet v2009.
     * Replaces GWPBS09_WestWales. Adjoins GWPBS22 Grid.
     */
    public const EPSG_GWWWA22_GRID = 'urn:ogc:def:crs:EPSG::10222';

    /**
     * Hanoi 1972 / Gauss-Kruger zone 18
     * Extent: Vietnam - onshore west of 108°E
     * Replaces use of Indian 1960 / UTM zone 48 after 1988. Replaced by VN-2000 / UTM zone 48N (CRS code 3405).
     */
    public const EPSG_HANOI_1972_GAUSS_KRUGER_ZONE_18 = 'urn:ogc:def:crs:EPSG::2044';

    /**
     * Hanoi 1972 / Gauss-Kruger zone 19
     * Extent: Vietnam - onshore east of 108°E
     * Replaces use of Indian 1960 / UTM zone 49 after 1988. Replaced by VN-2000 / UTM zone 48N (CRS code 3406).
     */
    public const EPSG_HANOI_1972_GAUSS_KRUGER_ZONE_19 = 'urn:ogc:def:crs:EPSG::2045';

    /**
     * Hanoi 1972 / GK 106 NE
     * Extent: Vietnam - onshore Vung Tau area.
     */
    public const EPSG_HANOI_1972_GK_106_NE = 'urn:ogc:def:crs:EPSG::2093';

    /**
     * Hartebeesthoek94 / Inverted Lo17
     * Extent: South Africa - onshore west of 18°E
     * Introduced from 1st January 2019 as workaround for software that cannot implement the official south-orientated
     * projection mathematics of the South African Survey Grid. These parameters emulate Hartebeesthoek94 / Lo17, CRS
     * code 2047. CAUTION: this definition supports emulation of geographical <> grid point coordinate conversions, but
     * applications need to be evaluated to verify whether other geometric calculations including but not limited to
     * calculation of bearing, grid convergence, area, etc. are handled correctly. Unexpected calculation results may
     * arise.
     */
    public const EPSG_HARTEBEESTHOEK94_INVERTED_LO17 = 'urn:ogc:def:crs:EPSG::11296';

    /**
     * Hartebeesthoek94 / Inverted Lo19
     * Extent: South Africa - onshore between 18°E and 20°E
     * Introduced from 1st January 2019 as workaround for software that cannot implement the official south-orientated
     * projection mathematics of the South African Survey Grid. These parameters emulate Hartebeesthoek94 / Lo19, CRS
     * code 2048. CAUTION: this definition supports emulation of geographical <> grid point coordinate conversions, but
     * applications need to be evaluated to verify whether other geometric calculations including but not limited to
     * calculation of bearing, grid convergence, area, etc. are handled correctly. Unexpected calculation results may
     * arise.
     */
    public const EPSG_HARTEBEESTHOEK94_INVERTED_LO19 = 'urn:ogc:def:crs:EPSG::11297';

    /**
     * Hartebeesthoek94 / Inverted Lo21
     * Extent: South Africa - onshore between 20°E and 22°E
     * Introduced from 1st January 2019 as workaround for software that cannot implement the official south-orientated
     * projection mathematics of the South African Survey Grid. These parameters emulate Hartebeesthoek94 / Lo21, CRS
     * code 2049. CAUTION: this definition supports emulation of geographical <> grid point coordinate conversions, but
     * applications need to be evaluated to verify whether other geometric calculations including but not limited to
     * calculation of bearing, grid convergence, area, etc. are handled correctly. Unexpected calculation results may
     * arise.
     */
    public const EPSG_HARTEBEESTHOEK94_INVERTED_LO21 = 'urn:ogc:def:crs:EPSG::11298';

    /**
     * Hartebeesthoek94 / Inverted Lo23
     * Extent: South Africa - onshore between 22°E and 24°E
     * Introduced from 1st January 2019 as workaround for software that cannot implement the official south-orientated
     * projection mathematics of the South African Survey Grid. These parameters emulate Hartebeesthoek94 / Lo23, CRS
     * code 2050. CAUTION: this definition supports emulation of geographical <> grid point coordinate conversions, but
     * applications need to be evaluated to verify whether other geometric calculations including but not limited to
     * calculation of bearing, grid convergence, area, etc. are handled correctly. Unexpected calculation results may
     * arise.
     */
    public const EPSG_HARTEBEESTHOEK94_INVERTED_LO23 = 'urn:ogc:def:crs:EPSG::11299';

    /**
     * Hartebeesthoek94 / Inverted Lo25
     * Extent: South Africa - onshore between 24°E and 26°E
     * Introduced from 1st January 2019 as workaround for software that cannot implement the official south-orientated
     * projection mathematics of the South African Survey Grid. These parameters emulate Hartebeesthoek94 / Lo25, CRS
     * code 2051. CAUTION: this definition supports emulation of geographical <> grid point coordinate conversions, but
     * applications need to be evaluated to verify whether other geometric calculations including but not limited to
     * calculation of bearing, grid convergence, area, etc. are handled correctly. Unexpected calculation results may
     * arise.
     */
    public const EPSG_HARTEBEESTHOEK94_INVERTED_LO25 = 'urn:ogc:def:crs:EPSG::11300';

    /**
     * Hartebeesthoek94 / Inverted Lo27
     * Extent: Lesotho - west of 28°E. South Africa - onshore between 26°E and 28°E
     * Introduced from 1st January 2019 as workaround for software that cannot implement the official south-orientated
     * projection mathematics of the South African Survey Grid. These parameters emulate Hartebeesthoek94 / Lo27, CRS
     * code 2052. CAUTION: this definition supports emulation of geographical <> grid point coordinate conversions, but
     * applications need to be evaluated to verify whether other geometric calculations including but not limited to
     * calculation of bearing, grid convergence, area, etc. are handled correctly. Unexpected calculation results may
     * arise.
     */
    public const EPSG_HARTEBEESTHOEK94_INVERTED_LO27 = 'urn:ogc:def:crs:EPSG::11303';

    /**
     * Hartebeesthoek94 / Inverted Lo29
     * Extent: Lesotho - east of 28°E. South Africa - onshore between 28°E and 30°E
     * Introduced from 1st January 2019 as workaround for software that cannot implement the official south-orientated
     * projection mathematics of the South African Survey Grid. These parameters emulate Hartebeesthoek94 / Lo29, CRS
     * code 2053. CAUTION: this definition supports emulation of geographical <> grid point coordinate conversions, but
     * applications need to be evaluated to verify whether other geometric calculations including but not limited to
     * calculation of bearing, grid convergence, area, etc. are handled correctly. Unexpected calculation results may
     * arise.
     */
    public const EPSG_HARTEBEESTHOEK94_INVERTED_LO29 = 'urn:ogc:def:crs:EPSG::11304';

    /**
     * Hartebeesthoek94 / Inverted Lo31
     * Extent: South Africa - onshore between 30°E and 32°E. Eswatini (Swaziland)
     * Introduced from 1st January 2019 as workaround for software that cannot implement the official south-orientated
     * projection mathematics of the South African Survey Grid. These parameters emulate Hartebeesthoek94 / Lo31, CRS
     * code 2054. CAUTION: this definition supports emulation of geographical <> grid point coordinate conversions, but
     * applications need to be evaluated to verify whether other geometric calculations including but not limited to
     * calculation of bearing, grid convergence, area, etc. are handled correctly. Unexpected calculation results may
     * arise.
     */
    public const EPSG_HARTEBEESTHOEK94_INVERTED_LO31 = 'urn:ogc:def:crs:EPSG::11305';

    /**
     * Hartebeesthoek94 / Inverted Lo33
     * Extent: South Africa - east of 32°E
     * Introduced from 1st January 2019 as workaround for software that cannot implement the official south-orientated
     * projection mathematics of the South African Survey Grid. These parameters emulate Hartebeesthoek94 / Lo33, CRS
     * code 2055. CAUTION: this definition supports emulation of geographical <> grid point coordinate conversions, but
     * applications need to be evaluated to verify whether other geometric calculations including but not limited to
     * calculation of bearing, grid convergence, area, etc. are handled correctly. Unexpected calculation results may
     * arise.
     */
    public const EPSG_HARTEBEESTHOEK94_INVERTED_LO33 = 'urn:ogc:def:crs:EPSG::11306';

    /**
     * Hartebeesthoek94 / Lo15
     * Extent: Namibia - Walvis Bay.
     */
    public const EPSG_HARTEBEESTHOEK94_LO15 = 'urn:ogc:def:crs:EPSG::2046';

    /**
     * Hartebeesthoek94 / Lo17
     * Extent: South Africa - onshore west of 18°E.
     */
    public const EPSG_HARTEBEESTHOEK94_LO17 = 'urn:ogc:def:crs:EPSG::2047';

    /**
     * Hartebeesthoek94 / Lo19
     * Extent: South Africa - onshore between 18°E and 20°E.
     */
    public const EPSG_HARTEBEESTHOEK94_LO19 = 'urn:ogc:def:crs:EPSG::2048';

    /**
     * Hartebeesthoek94 / Lo21
     * Extent: South Africa - onshore between 20°E and 22°E.
     */
    public const EPSG_HARTEBEESTHOEK94_LO21 = 'urn:ogc:def:crs:EPSG::2049';

    /**
     * Hartebeesthoek94 / Lo23
     * Extent: South Africa - onshore between 22°E and 24°E.
     */
    public const EPSG_HARTEBEESTHOEK94_LO23 = 'urn:ogc:def:crs:EPSG::2050';

    /**
     * Hartebeesthoek94 / Lo25
     * Extent: South Africa - onshore between 24°E and 26°E.
     */
    public const EPSG_HARTEBEESTHOEK94_LO25 = 'urn:ogc:def:crs:EPSG::2051';

    /**
     * Hartebeesthoek94 / Lo27
     * Extent: Lesotho - west of 28°E. South Africa - onshore between 26°E and 28°E.
     */
    public const EPSG_HARTEBEESTHOEK94_LO27 = 'urn:ogc:def:crs:EPSG::2052';

    /**
     * Hartebeesthoek94 / Lo29
     * Extent: Lesotho - east of 28°E. South Africa - onshore between 28°E and 30°E.
     */
    public const EPSG_HARTEBEESTHOEK94_LO29 = 'urn:ogc:def:crs:EPSG::2053';

    /**
     * Hartebeesthoek94 / Lo31
     * Extent: South Africa - onshore between 30°E and 32°E. Eswatini (Swaziland).
     */
    public const EPSG_HARTEBEESTHOEK94_LO31 = 'urn:ogc:def:crs:EPSG::2054';

    /**
     * Hartebeesthoek94 / Lo33
     * Extent: South Africa - east of 32°E.
     */
    public const EPSG_HARTEBEESTHOEK94_LO33 = 'urn:ogc:def:crs:EPSG::2055';

    /**
     * Hartebeesthoek94 / ZAF BSU Albers 25E
     * Extent: South Africa - mainland
     * Used for construction of the Basic Spatial Unit (BSU) grid. Came into use from 2019-01-01. Use is extended
     * northwards into neighbouring countries to include the river catchment areas of the Orange/Gariep and Limpopo
     * rivers.
     */
    public const EPSG_HARTEBEESTHOEK94_ZAF_BSU_ALBERS_25E = 'urn:ogc:def:crs:EPSG::9221';

    /**
     * Hartebeesthoek94 / ZAF BSU Albers 44E
     * Extent: South Africa - Marion Island and Prince Edward Island.
     */
    public const EPSG_HARTEBEESTHOEK94_ZAF_BSU_ALBERS_44E = 'urn:ogc:def:crs:EPSG::9222';

    /**
     * HD72 / EOV
     * Extent: Hungary.
     */
    public const EPSG_HD72_EOV = 'urn:ogc:def:crs:EPSG::23700';

    /**
     * Helle 1954 / Jan Mayen Grid
     * Extent: Jan Mayen - onshore.
     */
    public const EPSG_HELLE_1954_JAN_MAYEN_GRID = 'urn:ogc:def:crs:EPSG::3058';

    /**
     * Hito XVIII 1963 / Argentina 2
     * Extent: Argentina - Tierra del Fuego onshore west of 67°30'W.
     */
    public const EPSG_HITO_XVIII_1963_ARGENTINA_2 = 'urn:ogc:def:crs:EPSG::2083';

    /**
     * Hito XVIII 1963 / UTM zone 19S
     * Extent: Argentina - Tierra del Fuego offshore Atlantic west of 66°W.
     */
    public const EPSG_HITO_XVIII_1963_UTM_ZONE_19S = 'urn:ogc:def:crs:EPSG::2084';

    /**
     * Hjorsey 1955 / Lambert 1955
     * Extent: Iceland - mainland
     * Replaces Reykjavik 1900 / Lambert 1900 (CRS code 3052). Replaced by ISN93 / Lambert 1993 (CRS code 3057).
     */
    public const EPSG_HJORSEY_1955_LAMBERT_1955 = 'urn:ogc:def:crs:EPSG::3053';

    /**
     * Hjorsey 1955 / UTM zone 26N
     * Extent: Iceland - mainland west of 24°W
     * Replaced by ISN93 / Lambert 1993 (CRS code 3057).
     */
    public const EPSG_HJORSEY_1955_UTM_ZONE_26N = 'urn:ogc:def:crs:EPSG::3054';

    /**
     * Hjorsey 1955 / UTM zone 27N
     * Extent: Iceland - mainland between 24°W and 18°W
     * Replaced by ISN93 / Lambert 1993 (CRS code 3057).
     */
    public const EPSG_HJORSEY_1955_UTM_ZONE_27N = 'urn:ogc:def:crs:EPSG::3055';

    /**
     * Hjorsey 1955 / UTM zone 28N
     * Extent: Iceland - mainland east of 18°W
     * Replaced by ISN93 / Lambert 1993 (CRS code 3057).
     */
    public const EPSG_HJORSEY_1955_UTM_ZONE_28N = 'urn:ogc:def:crs:EPSG::3056';

    /**
     * Hong Kong 1963 Grid System
     * Extent: Hong Kong
     * Replaced by Hong Kong 1980 Grid System (CRS code 2326).
     */
    public const EPSG_HONG_KONG_1963_GRID_SYSTEM = 'urn:ogc:def:crs:EPSG::3407';

    /**
     * Hong Kong 1980 Grid System
     * Extent: Hong Kong
     * Replaces Hong Kong 1963 Grid System.
     */
    public const EPSG_HONG_KONG_1980_GRID_SYSTEM = 'urn:ogc:def:crs:EPSG::2326';

    /**
     * HS2 Survey Grid
     * Extent: UK - HS2 phases 1 and 2a railway corridor from London to Birmingham, Lichfield and Crewe
     * HS2 Survey Grid is equivalent to the tailored zero-distortion ETRS89-based SnakeGrid HS2P1+14, the Snake
     * projection emulated using an NTv2 transformation (code 9302) and a Transverse Mercator map projection (code
     * 9301).
     */
    public const EPSG_HS2_SURVEY_GRID = 'urn:ogc:def:crs:EPSG::9300';

    /**
     * @deprecated use EPSG_ETRS89_HRV_HTRS96_CROATIA_LCC instead
     */
    public const EPSG_HTRS96_CROATIA_LCC = 'urn:ogc:def:crs:EPSG::3766';

    /**
     * @deprecated use EPSG_ETRS89_HRV_HTRS96_CROATIA_TM instead
     */
    public const EPSG_HTRS96_CROATIA_TM = 'urn:ogc:def:crs:EPSG::3765';

    /**
     * @deprecated use EPSG_ETRS89_HRV_HTRS96_UTM_ZONE_33N instead
     */
    public const EPSG_HTRS96_UTM_ZONE_33N = 'urn:ogc:def:crs:EPSG::3767';

    /**
     * @deprecated use EPSG_ETRS89_HRV_HTRS96_UTM_ZONE_34N instead
     */
    public const EPSG_HTRS96_UTM_ZONE_34N = 'urn:ogc:def:crs:EPSG::3768';

    /**
     * HULLEE13 Grid
     * Extent: UK - on or related to the rail route from the Morley tunnel through Leeds to Hull
     * Defined through transformation ETRS89-GBR [OSNet v2009] to HULLEE13-IRF (1) (code 9965) and map projection
     * HULLEE13-TM (code 9966). Emulates the HULLEE13 Snake projection applied to ETRS89 as realized through OSNet
     * v2009.
     */
    public const EPSG_HULLEE13_GRID = 'urn:ogc:def:crs:EPSG::9967';

    /**
     * Hu Tzu Shan 1950 / UTM zone 51N
     * Extent: Taiwan, Republic of China - onshore - Taiwan Island, Penghu (Pescadores) Islands.
     */
    public const EPSG_HU_TZU_SHAN_1950_UTM_ZONE_51N = 'urn:ogc:def:crs:EPSG::3829';

    /**
     * ID74 / UTM zone 46N
     * Extent: Indonesia - onshore west of 96°E
     * Replaced by DGN95 / UTM zone 46N.
     */
    public const EPSG_ID74_UTM_ZONE_46N = 'urn:ogc:def:crs:EPSG::23846';

    /**
     * ID74 / UTM zone 47N
     * Extent: Indonesia - onshore north of equator and between 96°E and 102°E
     * Replaced by DGN95 / UTM zone 47N.
     */
    public const EPSG_ID74_UTM_ZONE_47N = 'urn:ogc:def:crs:EPSG::23847';

    /**
     * ID74 / UTM zone 47S
     * Extent: Indonesia - onshore south of equator and between 96°E and 102°E
     * Replaced by DGN95 / UTM zone 47S.
     */
    public const EPSG_ID74_UTM_ZONE_47S = 'urn:ogc:def:crs:EPSG::23887';

    /**
     * ID74 / UTM zone 48N
     * Extent: Indonesia - onshore north of equator and between 102°E and 108°E
     * Replaced by DGN95 / UTM zone 48N.
     */
    public const EPSG_ID74_UTM_ZONE_48N = 'urn:ogc:def:crs:EPSG::23848';

    /**
     * ID74 / UTM zone 48S
     * Extent: Indonesia - onshore south of equator and between 102°E and 108°E
     * Replaced by DGN95 / UTM zone 48S.
     */
    public const EPSG_ID74_UTM_ZONE_48S = 'urn:ogc:def:crs:EPSG::23888';

    /**
     * ID74 / UTM zone 49N
     * Extent: Indonesia - onshore north of equator and between 108°E and 114°E
     * Replaced by DGN95 / UTM zone 49N.
     */
    public const EPSG_ID74_UTM_ZONE_49N = 'urn:ogc:def:crs:EPSG::23849';

    /**
     * ID74 / UTM zone 49S
     * Extent: Indonesia - onshore south of equator and between 108°E and 114°E
     * Replaced by DGN95 / UTM zone 49S.
     */
    public const EPSG_ID74_UTM_ZONE_49S = 'urn:ogc:def:crs:EPSG::23889';

    /**
     * ID74 / UTM zone 50N
     * Extent: Indonesia - onshore north of equator and between 114°E and 120°E
     * Replaced by DGN95 / UTM zone 50N.
     */
    public const EPSG_ID74_UTM_ZONE_50N = 'urn:ogc:def:crs:EPSG::23850';

    /**
     * ID74 / UTM zone 50S
     * Extent: Indonesia - onshore south of equator and between 114°E and 120°E
     * Replaced by DGN95 / UTM zone 50S.
     */
    public const EPSG_ID74_UTM_ZONE_50S = 'urn:ogc:def:crs:EPSG::23890';

    /**
     * ID74 / UTM zone 51N
     * Extent: Indonesia - onshore north of equator and between 120°E and 126°E
     * Replaced by DGN95 / UTM zone 51N.
     */
    public const EPSG_ID74_UTM_ZONE_51N = 'urn:ogc:def:crs:EPSG::23851';

    /**
     * ID74 / UTM zone 51S
     * Extent: Indonesia - onshore south of equator and between 120°E and 126°E
     * Replaced by DGN95 / UTM zone 51S.
     */
    public const EPSG_ID74_UTM_ZONE_51S = 'urn:ogc:def:crs:EPSG::23891';

    /**
     * ID74 / UTM zone 52N
     * Extent: Indonesia - onshore north of equator and between 126°E and 132°E
     * Replaced by DGN95 / UTM zone 52N.
     */
    public const EPSG_ID74_UTM_ZONE_52N = 'urn:ogc:def:crs:EPSG::23852';

    /**
     * ID74 / UTM zone 52S
     * Extent: Indonesia - onshore south of equator and between 126°E and 132°E
     * Replaced by DGN95 / UTM zone 52S.
     */
    public const EPSG_ID74_UTM_ZONE_52S = 'urn:ogc:def:crs:EPSG::23892';

    /**
     * ID74 / UTM zone 53S
     * Extent: Indonesia - onshore south of equator and between 132°E and 138°E
     * Replaced by DGN95 / UTM zone 53S.
     */
    public const EPSG_ID74_UTM_ZONE_53S = 'urn:ogc:def:crs:EPSG::23893';

    /**
     * ID74 / UTM zone 54S
     * Extent: Indonesia - onshore east of 138°E
     * Replaced by DGN95 / UTM zone 54S.
     */
    public const EPSG_ID74_UTM_ZONE_54S = 'urn:ogc:def:crs:EPSG::23894';

    /**
     * IGCB 1955 / Congo TM zone 12
     * Extent: The Democratic Republic of the Congo (Zaire) - onshore west of 13°E
     * Oil industry operations used IGBC 1955 / UTM zone 33S (code 3342).
     */
    public const EPSG_IGCB_1955_CONGO_TM_ZONE_12 = 'urn:ogc:def:crs:EPSG::3339';

    /**
     * IGCB 1955 / Congo TM zone 14
     * Extent: The Democratic Republic of the Congo (Zaire) - between 13°E to 15°E
     * Oil industry operations used IGBC 1955 / UTM zone 33S (code 3342).
     */
    public const EPSG_IGCB_1955_CONGO_TM_ZONE_14 = 'urn:ogc:def:crs:EPSG::3340';

    /**
     * IGCB 1955 / Congo TM zone 16
     * Extent: The Democratic Republic of the Congo (Zaire) - Bas Congo east of 15°E
     * Oil industry operations used IGBC 1955 / UTM zone 33S (code 3342).
     */
    public const EPSG_IGCB_1955_CONGO_TM_ZONE_16 = 'urn:ogc:def:crs:EPSG::3341';

    /**
     * IGCB 1955 / UTM zone 33S
     * Extent: The Democratic Republic of the Congo (Zaire) - Lower Congo (Bas Congo).
     */
    public const EPSG_IGCB_1955_UTM_ZONE_33S = 'urn:ogc:def:crs:EPSG::3342';

    /**
     * IGC 1962 / Congo TM zone 12
     * Extent: The Democratic Republic of the Congo (Zaire) - onshore west of 13°E.
     */
    public const EPSG_IGC_1962_CONGO_TM_ZONE_12 = 'urn:ogc:def:crs:EPSG::3318';

    /**
     * IGC 1962 / Congo TM zone 14
     * Extent: The Democratic Republic of the Congo (Zaire) - between 13°E to 15°E.
     */
    public const EPSG_IGC_1962_CONGO_TM_ZONE_14 = 'urn:ogc:def:crs:EPSG::3319';

    /**
     * IGC 1962 / Congo TM zone 16
     * Extent: The Democratic Republic of the Congo (Zaire) - adjacent to 6th parallel south traverse between 15°E and
     * 17°E.
     */
    public const EPSG_IGC_1962_CONGO_TM_ZONE_16 = 'urn:ogc:def:crs:EPSG::3320';

    /**
     * IGC 1962 / Congo TM zone 18
     * Extent: The Democratic Republic of the Congo (Zaire) - adjacent to 6th parallel traverse between 17°E and 19°E.
     */
    public const EPSG_IGC_1962_CONGO_TM_ZONE_18 = 'urn:ogc:def:crs:EPSG::3321';

    /**
     * IGC 1962 / Congo TM zone 20
     * Extent: The Democratic Republic of the Congo (Zaire) - adjacent to 6th parallel south traverse between 19°E and
     * 21°E.
     */
    public const EPSG_IGC_1962_CONGO_TM_ZONE_20 = 'urn:ogc:def:crs:EPSG::3322';

    /**
     * IGC 1962 / Congo TM zone 22
     * Extent: The Democratic Republic of the Congo (Zaire) - adjacent to 6th parallel south traverse between 21°E and
     * 23°E.
     */
    public const EPSG_IGC_1962_CONGO_TM_ZONE_22 = 'urn:ogc:def:crs:EPSG::3323';

    /**
     * IGC 1962 / Congo TM zone 24
     * Extent: The Democratic Republic of the Congo (Zaire) - adjacent to 6th parallel south traverse between 23°E and
     * 25°E.
     */
    public const EPSG_IGC_1962_CONGO_TM_ZONE_24 = 'urn:ogc:def:crs:EPSG::3324';

    /**
     * IGC 1962 / Congo TM zone 26
     * Extent: The Democratic Republic of the Congo (Zaire) - adjacent to 6th parallel south traverse between 25°E and
     * 27°E.
     */
    public const EPSG_IGC_1962_CONGO_TM_ZONE_26 = 'urn:ogc:def:crs:EPSG::3325';

    /**
     * IGC 1962 / Congo TM zone 28
     * Extent: The Democratic Republic of the Congo (Zaire) - adjacent to 6th parallel south traverse between 27°E and
     * 29°E.
     */
    public const EPSG_IGC_1962_CONGO_TM_ZONE_28 = 'urn:ogc:def:crs:EPSG::3326';

    /**
     * IGC 1962 / Congo TM zone 30
     * Extent: The Democratic Republic of the Congo (Zaire) - adjacent to 6th parallel south traverse and east of 29°E.
     */
    public const EPSG_IGC_1962_CONGO_TM_ZONE_30 = 'urn:ogc:def:crs:EPSG::3327';

    /**
     * @deprecated use EPSG_ETRS89_ITA_IGM95_UTM_ZONE_32N instead
     */
    public const EPSG_IGM95_UTM_ZONE_32N = 'urn:ogc:def:crs:EPSG::3064';

    /**
     * @deprecated use EPSG_ETRS89_ITA_IGM95_UTM_ZONE_33N instead
     */
    public const EPSG_IGM95_UTM_ZONE_33N = 'urn:ogc:def:crs:EPSG::3065';

    /**
     * @deprecated use EPSG_ETRS89_ITA_IGM95_UTM_ZONE_34N instead
     */
    public const EPSG_IGM95_UTM_ZONE_34N = 'urn:ogc:def:crs:EPSG::9716';

    /**
     * IGN53 Mare / UTM zone 58S
     * Extent: New Caledonia - Loyalty Islands - Mare - west of 168°E
     * Replaced by RGNC91-93 / Lambert Caledonie (CRS code 3163).
     */
    public const EPSG_IGN53_MARE_UTM_ZONE_58S = 'urn:ogc:def:crs:EPSG::2995';

    /**
     * IGN53 Mare / UTM zone 59S
     * Extent: New Caledonia - Loyalty Islands - Mare - east of 168°E
     * Replaced by RGNC91-93 / Lambert Caledonie (CRS code 3163).
     */
    public const EPSG_IGN53_MARE_UTM_ZONE_59S = 'urn:ogc:def:crs:EPSG::3172';

    /**
     * IGN56 Lifou / UTM zone 58S
     * Extent: New Caledonia - Loyalty Islands - Lifou
     * Replaced by RGNC91-93 / Lambert Caledonie (CRS code 3163).
     */
    public const EPSG_IGN56_LIFOU_UTM_ZONE_58S = 'urn:ogc:def:crs:EPSG::2981';

    /**
     * IGN63 Hiva Oa / UTM zone 7S
     * Extent: French Polynesia - Marquesas Islands - Hiva Oa and Tahuata
     * Replaced by RGPF / UTM zone 7S, CRS code 3298.
     */
    public const EPSG_IGN63_HIVA_OA_UTM_ZONE_7S = 'urn:ogc:def:crs:EPSG::3302';

    /**
     * IGN72 Grande Terre / UTM zone 58S
     * Extent: New Caledonia - Grande Terre
     * Replaced by RGNC91-93 / Lambert Caledonie (CRS code 3163).
     */
    public const EPSG_IGN72_GRANDE_TERRE_UTM_ZONE_58S = 'urn:ogc:def:crs:EPSG::3060';

    /**
     * IGN72 Nuku Hiva / UTM zone 7S
     * Extent: French Polynesia - Marquesas Islands - Nuku Hiva, Ua Huka and Ua Pou
     * Replaced by RGPF / UTM zone 7S, CRS code 3298.
     */
    public const EPSG_IGN72_NUKU_HIVA_UTM_ZONE_7S = 'urn:ogc:def:crs:EPSG::2978';

    /**
     * IGN 1962 Kerguelen / UTM zone 42S
     * Extent: French Southern Territories - Kerguelen onshore
     * Replaced by RGTAAF07 / UTM zone 42S (CRS code 7079).
     */
    public const EPSG_IGN_1962_KERGUELEN_UTM_ZONE_42S = 'urn:ogc:def:crs:EPSG::3336';

    /**
     * IGN Astro 1960 / UTM zone 28N
     * Extent: Mauritania - onshore west of 12°W
     * Mining title descriptions referring only to "Clarke 1880 ellipsoid, UTM zone 28" should be assumed to be
     * referenced to this CRS. Oil industry considers "Mauritanian Mining Cadastre 1999 / UTM zone 28N" to be exactly
     * defined through tfm code 15857.
     */
    public const EPSG_IGN_ASTRO_1960_UTM_ZONE_28N = 'urn:ogc:def:crs:EPSG::3367';

    /**
     * IGN Astro 1960 / UTM zone 29N
     * Extent: Mauritania - between 12°W and 6°W
     * Mining title descriptions referring only to "Clarke 1880 ellipsoid, UTM zone 29" should be assumed to be
     * referenced to this CRS. Oil industry considers "Mauritanian Mining Cadastre 1999 / UTM zone 29N" to be exactly
     * defined through tfm code 15858.
     */
    public const EPSG_IGN_ASTRO_1960_UTM_ZONE_29N = 'urn:ogc:def:crs:EPSG::3368';

    /**
     * IGN Astro 1960 / UTM zone 30N
     * Extent: Mauritania - east of 6°W
     * Mining title descriptions referring only to "Clarke 1880 ellipsoid, UTM zone 30" should be assumed to be
     * referenced to this CRS. Oil industry considers "Mauritanian Mining Cadastre 1999 / UTM zone 30N" to be exactly
     * defined through tfm code 15859.
     */
    public const EPSG_IGN_ASTRO_1960_UTM_ZONE_30N = 'urn:ogc:def:crs:EPSG::3369';

    /**
     * IGRS / UTM zone 37N
     * Extent: Iraq - west of 42°E.
     */
    public const EPSG_IGRS_UTM_ZONE_37N = 'urn:ogc:def:crs:EPSG::3890';

    /**
     * IGRS / UTM zone 38N
     * Extent: Iraq - between 42°E and 48°E.
     */
    public const EPSG_IGRS_UTM_ZONE_38N = 'urn:ogc:def:crs:EPSG::3891';

    /**
     * IGRS / UTM zone 39N
     * Extent: Iraq - east of 48°E.
     */
    public const EPSG_IGRS_UTM_ZONE_39N = 'urn:ogc:def:crs:EPSG::3892';

    /**
     * Indian 1954 / UTM zone 46N
     * Extent: Myanmar (Burma) - onshore west of 96°E.
     */
    public const EPSG_INDIAN_1954_UTM_ZONE_46N = 'urn:ogc:def:crs:EPSG::23946';

    /**
     * Indian 1954 / UTM zone 47N
     * Extent: Myanmar (Burma) - onshore east of 96°E; Thailand - onshore west of 102°E.
     */
    public const EPSG_INDIAN_1954_UTM_ZONE_47N = 'urn:ogc:def:crs:EPSG::23947';

    /**
     * Indian 1954 / UTM zone 48N
     * Extent: Thailand - onshore east of 102°E.
     */
    public const EPSG_INDIAN_1954_UTM_ZONE_48N = 'urn:ogc:def:crs:EPSG::23948';

    /**
     * Indian 1960 / TM 106 NE
     * Extent: Vietnam - offshore - Cuu Long basin and northwestern part of Nam Con Son basin.
     */
    public const EPSG_INDIAN_1960_TM_106_NE = 'urn:ogc:def:crs:EPSG::3176';

    /**
     * Indian 1960 / UTM zone 48N
     * Extent: Cambodia; Vietnam west of 108°E
     * In Vietnam replaced by Hanoi 72 / Gauss zone 18 from 1988 onwards.
     */
    public const EPSG_INDIAN_1960_UTM_ZONE_48N = 'urn:ogc:def:crs:EPSG::3148';

    /**
     * Indian 1960 / UTM zone 49N
     * Extent: Vietnam - onshore east of 108°E
     * Replaced by Hanoi 72 / Gauss zone 18 from 1988 onwards.
     */
    public const EPSG_INDIAN_1960_UTM_ZONE_49N = 'urn:ogc:def:crs:EPSG::3149';

    /**
     * Indian 1975 / UTM zone 47N
     * Extent: Thailand - onshore west of 102°E plus offshore Gulf of Thailand west of 102°E.
     */
    public const EPSG_INDIAN_1975_UTM_ZONE_47N = 'urn:ogc:def:crs:EPSG::24047';

    /**
     * Indian 1975 / UTM zone 48N
     * Extent: Thailand east of 102°E.
     */
    public const EPSG_INDIAN_1975_UTM_ZONE_48N = 'urn:ogc:def:crs:EPSG::24048';

    /**
     * @deprecated use EPSG_ETRS89_IRE_ETRF2000_IRISH_TRANSVERSE_MERCATOR instead
     */
    public const EPSG_IRENET95_IRISH_TRANSVERSE_MERCATOR = 'urn:ogc:def:crs:EPSG::2157';

    /**
     * @deprecated use EPSG_ETRS89_IRE_ETRF2000_UTM_ZONE_29N instead
     */
    public const EPSG_IRENET95_UTM_ZONE_29N = 'urn:ogc:def:crs:EPSG::2158';

    /**
     * ISN2004 / LAEA Europe
     * Extent: Iceland
     * At applicable scales and usages, may be considered consistent with ETRS89-extended / LAEA Europe (CRS code
     * 3035): see CT 9041. Replaced by ISN2016 / LAEA Europe (CRS code 9039).
     */
    public const EPSG_ISN2004_LAEA_EUROPE = 'urn:ogc:def:crs:EPSG::5638';

    /**
     * ISN2004 / LAEA Iceland
     * Extent: Iceland.
     */
    public const EPSG_ISN2004_LAEA_ICELAND = 'urn:ogc:def:crs:EPSG::9947';

    /**
     * ISN2004 / Lambert 2004
     * Extent: Iceland
     * Replaces ISN93 / Lambert 1993 (CRS code 3057).
     */
    public const EPSG_ISN2004_LAMBERT_2004 = 'urn:ogc:def:crs:EPSG::5325';

    /**
     * ISN2004 / LCC Europe
     * Extent: Iceland
     * At applicable scales (1:500,000 and smaller) may be considered consistent with ETRS89-extended / LCC Europe (CRS
     * code 3034): see CT 9042. Replaced by ISN2016 / LCC Europe (CRS code 9040).
     */
    public const EPSG_ISN2004_LCC_EUROPE = 'urn:ogc:def:crs:EPSG::5639';

    /**
     * ISN2016 / LAEA Europe
     * Extent: Iceland
     * At applicable scales and usages, may be considered consistent with ETRS89-extended / LAEA Europe (CRS code
     * 3035): see CT 9043. Replaces ISN2004 / LAEA Europe (CRS code 5638).
     */
    public const EPSG_ISN2016_LAEA_EUROPE = 'urn:ogc:def:crs:EPSG::9039';

    /**
     * ISN2016 / Lambert 2016
     * Extent: Iceland
     * Replaces ISN2004 / Lambert 2004 (CRS code 5325) from September 2017.
     */
    public const EPSG_ISN2016_LAMBERT_2016 = 'urn:ogc:def:crs:EPSG::8088';

    /**
     * ISN2016 / LCC Europe
     * Extent: Iceland
     * At applicable scales (1:500,000 and smaller) may be considered consistent with ETRS89-extended / LCC Europe (CRS
     * code 3034): see CT 9044. Replaces ISN2004 / LCC Europe (CRS code 5639).
     */
    public const EPSG_ISN2016_LCC_EUROPE = 'urn:ogc:def:crs:EPSG::9040';

    /**
     * ISN93 / Lambert 1993
     * Extent: Iceland
     * Replaces Hjorsey 1955 / Lambert 1955 (CRS code 3053). Replaced by ISN2004 / Lambert 2004 (CRS code 5325).
     */
    public const EPSG_ISN93_LAMBERT_1993 = 'urn:ogc:def:crs:EPSG::3057';

    /**
     * Israeli Grid 05
     * Extent: Israel - onshore; Palestine onshore
     * Replaces Israel 1993 / Israeli TM Grid (CRS code 2039). As an approximation at the one metre level these grids
     * can be considered coincident. Replaced by Israeli Grid 05/12 (code 6991). Derived from IGD05 through official
     * transformation details unknown.
     */
    public const EPSG_ISRAELI_GRID_05 = 'urn:ogc:def:crs:EPSG::6984';

    /**
     * Israeli Grid 05/12
     * Extent: Israel - onshore; Palestine onshore
     * Derived from IGD05/12 (CRS code 6987) through official transformation (code 6993) and Israeli TM projection.
     * Replaces IG05 (CRS code 6984). This grid IG05/12 coincident with IG05 at the 1dm level and with Israeli New Grid
     * (CRS code 2039) at the 1m level.
     */
    public const EPSG_ISRAELI_GRID_05_12 = 'urn:ogc:def:crs:EPSG::6991';

    /**
     * Israel 1993 / Israeli TM Grid
     * Extent: Israel - onshore; Palestine onshore
     * Replaces Israeli CS Grid (EPSG code 28193) from June 1998. Replaced by Israeli Grid 05 (IG05) (CRS code 6984)
     * for precise applications.
     */
    public const EPSG_ISRAEL_1993_ISRAELI_TM_GRID = 'urn:ogc:def:crs:EPSG::2039';

    /**
     * JAD2001 / Jamaica Metric Grid
     * Extent: Jamaica - onshore
     * Replaces JAD69 / Jamaica National Grid (CRS code 24200).
     */
    public const EPSG_JAD2001_JAMAICA_METRIC_GRID = 'urn:ogc:def:crs:EPSG::3448';

    /**
     * JAD2001 / UTM zone 17N
     * Extent: Jamaica - west of 78°W
     * See JAD2001 / Jamaica Metric Grid (CRS code 3448) for land applications.
     */
    public const EPSG_JAD2001_UTM_ZONE_17N = 'urn:ogc:def:crs:EPSG::3449';

    /**
     * JAD2001 / UTM zone 18N
     * Extent: Jamaica - east of 78°W
     * See JAD2001 / Jamaica Metric Grid (CRS code 3448) for land applications.
     */
    public const EPSG_JAD2001_UTM_ZONE_18N = 'urn:ogc:def:crs:EPSG::3450';

    /**
     * JAD69 / Jamaica National Grid
     * Extent: Jamaica - onshore
     * Replaces Jamaica 1875 / Jamaica (Old Grid) (CRS code 24100). Replaced by JAD2001 / Jamaica Metric Grid (CRS code
     * 3448).
     */
    public const EPSG_JAD69_JAMAICA_NATIONAL_GRID = 'urn:ogc:def:crs:EPSG::24200';

    /**
     * Jamaica 1875 / Jamaica (Old Grid)
     * Extent: Jamaica - onshore
     * Replaced by JAD69 / Jamaica National Grid (CRS code 24200).
     */
    public const EPSG_JAMAICA_1875_JAMAICA_OLD_GRID = 'urn:ogc:def:crs:EPSG::24100';

    /**
     * JGD2000 / Japan Plane Rectangular CS I
     * Extent: Japan - onshore - Kyushu west of approximately 130°E - Nagasaki-ken; islands of Kagoshima-ken between
     * 27°N and 32°N and between 128°18'E and 130°E (between 128°18'E and 30°13'E for Amami islands)
     * Replaces Tokyo / Japan Plane Rectangular CS I (code 30161).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_I = 'urn:ogc:def:crs:EPSG::2443';

    /**
     * JGD2000 / Japan Plane Rectangular CS II
     * Extent: Japan - onshore - Kyushu east of approximately 130°E - Fukuoka-ken; Saga-ken; Kumamoto-ken; Oita-ken;
     * Miyazaki-ken; Kagoshima-ken (except for area within Japan Plane Rectangular Coordinate System zone I)
     * Replaces Tokyo / Japan Plane Rectangular CS II (code 30162).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_II = 'urn:ogc:def:crs:EPSG::2444';

    /**
     * JGD2000 / Japan Plane Rectangular CS III
     * Extent: Japan - onshore - Honshu west of approximately 133°15'E - Yamaguchi-ken; Shimane-ken; Hiroshima-ken
     * Replaces Tokyo / Japan Plane Rectangular CS III (code 30163).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_III = 'urn:ogc:def:crs:EPSG::2445';

    /**
     * JGD2000 / Japan Plane Rectangular CS IV
     * Extent: Japan - onshore - Shikoku - Kagawa-ken; Ehime-ken; Tokushima-ken; Kochi-ken
     * Replaces Tokyo / Japan Plane Rectangular CS IV (code 30164).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_IV = 'urn:ogc:def:crs:EPSG::2446';

    /**
     * JGD2000 / Japan Plane Rectangular CS IX
     * Extent: Japan - onshore - Honshu - Tokyo-to. (Excludes offshore island areas of Tokyo-to covered by Japan Plane
     * Rectangular Coordinate System zones XIV, XVIII and XIX)
     * Replaces Tokyo / Japan Plane Rectangular CS IX (code 30169).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_IX = 'urn:ogc:def:crs:EPSG::2451';

    /**
     * JGD2000 / Japan Plane Rectangular CS V
     * Extent: Japan - onshore - Honshu between approximately 133°15'E and 135°10'E - Hyogo-ken; Tottori-ken;
     * Okayama-ken
     * Replaces Tokyo / Japan Plane Rectangular CS V (code 30165).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_V = 'urn:ogc:def:crs:EPSG::2447';

    /**
     * JGD2000 / Japan Plane Rectangular CS VI
     * Extent: Japan - onshore - Honshu between approximately 135°10'E and 136°45'E - Kyoto-fu; Osaka-fu; Fukui-ken;
     * Shiga-ken; Mie-ken; Nara-ken; Wakayama-ken
     * Replaces Tokyo / Japan Plane Rectangular CS VI (code 30166).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_VI = 'urn:ogc:def:crs:EPSG::2448';

    /**
     * JGD2000 / Japan Plane Rectangular CS VII
     * Extent: Japan - onshore - Honshu between approximately 136°15'E and 137°45'E - Ishikawa-ken; Toyama-ken;
     * Gifu-ken; Aichi-ken
     * Replaces Tokyo / Japan Plane Rectangular CS VII (code 30167).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_VII = 'urn:ogc:def:crs:EPSG::2449';

    /**
     * JGD2000 / Japan Plane Rectangular CS VIII
     * Extent: Japan - onshore - Honshu between approximately 137°45'E and 139°E - Niigata-ken; Nagano-ken;
     * Yamanashi-ken; Shizuoka-ken
     * Replaces Tokyo / Japan Plane Rectangular CS VIII (code 30168).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_VIII = 'urn:ogc:def:crs:EPSG::2450';

    /**
     * JGD2000 / Japan Plane Rectangular CS X
     * Extent: Japan - onshore - Honshu north of 38°N approximately - Aomori-ken; Akita-ken; Yamagata-ken; Iwate-ken;
     * Miyagi-ken
     * Replaces Tokyo / Japan Plane Rectangular CS X (code 30170).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_X = 'urn:ogc:def:crs:EPSG::2452';

    /**
     * JGD2000 / Japan Plane Rectangular CS XI
     * Extent: Japan - onshore - Hokkaido west of approximately 141°E - Otaru city; Hakodate city; Date city; Usu-gun
     * and Abuta-gun of Iburi-shicho; Hiyama-shicho; Shiribeshi-shicho; Oshima-shicho
     * Replaces Tokyo / Japan Plane Rectangular CS XI (code 30171).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_XI = 'urn:ogc:def:crs:EPSG::2453';

    /**
     * JGD2000 / Japan Plane Rectangular CS XII
     * Extent: Japan - onshore - Hokkaido between approximately 141°E and 143°E - Sapporo city; Asahikawa city;
     * Wakkanai city; Rumoi city; Bibai city; Yubari city; Iwamizawa city; Tomakomai city; Muroran city; Shibetsu city;
     * Nayoro city; Ashibetsu city; Akabira city; Mikasa city; Takikawa city; Sunagawa city; Ebetsu city; Chitose city;
     * Utashinai city; Fukagawa city; Monbetsu city; Furano city; Noboribetsu city; Eniwa city; Ishikari-shicho;
     * Monbetsu-gun of Abashiri-shicho; Kamikawa-shicho; Soya-shicho; Hidaka-shicho; Iburi-shicho (except Usu-gun and
     * Abuta-gun); Sorachi-shicho; Rumoi-shicho
     * Replaces Tokyo / Japan Plane Rectangular CS XII (code 30172).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_XII = 'urn:ogc:def:crs:EPSG::2454';

    /**
     * JGD2000 / Japan Plane Rectangular CS XIII
     * Extent: Japan - onshore - Hokkaido east of approximately 143°E - Kitami city; Obihiro city; Kushiro city;
     * Abashiri city; Nemuro city; Nemuro-shicho; Kushiro-shicho; Abashiri-shicho (except Monbetsu-gun); Tokachi-shicho
     * Replaces Tokyo / Japan Plane Rectangular CS XIII (code 30173).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_XIII = 'urn:ogc:def:crs:EPSG::2455';

    /**
     * JGD2000 / Japan Plane Rectangular CS XIV
     * Extent: Japan - onshore - Tokyo-to south of 28°N and between 140°30'E and 143°E
     * Replaces Tokyo / Japan Plane Rectangular CS XIV (code 30174).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_XIV = 'urn:ogc:def:crs:EPSG::2456';

    /**
     * JGD2000 / Japan Plane Rectangular CS XIX
     * Extent: Japan - onshore - Tokyo-to south of 28°N and east of 143°E - Minamitori-shima (Marcus Island)
     * Replaces Tokyo / Japan Plane Rectangular CS XIX (code 30179).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_XIX = 'urn:ogc:def:crs:EPSG::2461';

    /**
     * JGD2000 / Japan Plane Rectangular CS XV
     * Extent: Japan - onshore - Okinawa-ken between 126°E and 130°E
     * Replaces Tokyo / Japan Plane Rectangular CS XV (code 30175).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_XV = 'urn:ogc:def:crs:EPSG::2457';

    /**
     * JGD2000 / Japan Plane Rectangular CS XVI
     * Extent: Japan - onshore - Okinawa-ken west of 126°E
     * Replaces Tokyo / Japan Plane Rectangular CS XVI (code 30176).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_XVI = 'urn:ogc:def:crs:EPSG::2458';

    /**
     * JGD2000 / Japan Plane Rectangular CS XVII
     * Extent: Japan - onshore Okinawa-ken east of 130°E
     * Replaces Tokyo / Japan Plane Rectangular CS XVII (code 30177).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_XVII = 'urn:ogc:def:crs:EPSG::2459';

    /**
     * JGD2000 / Japan Plane Rectangular CS XVIII
     * Extent: Japan - onshore - Tokyo-to south of 28°N and west of 140°30'E
     * Replaces Tokyo / Japan Plane Rectangular CS XVIII (code 30178).
     */
    public const EPSG_JGD2000_JAPAN_PLANE_RECTANGULAR_CS_XVIII = 'urn:ogc:def:crs:EPSG::2460';

    /**
     * JGD2000 / UTM zone 51N
     * Extent: Japan - west of 126°E
     * Replaces Tokyo / UTM zone 51N (code 3092). Replaced by JGD2011 / UTM zone 51N (code 6688).
     */
    public const EPSG_JGD2000_UTM_ZONE_51N = 'urn:ogc:def:crs:EPSG::3097';

    /**
     * JGD2000 / UTM zone 52N
     * Extent: Japan - between 126°E and 132°E
     * Replaces Tokyo / UTM zone 52N (code 3093). Replaced by JGD2011 / UTM zone 52N (code 6689).
     */
    public const EPSG_JGD2000_UTM_ZONE_52N = 'urn:ogc:def:crs:EPSG::3098';

    /**
     * JGD2000 / UTM zone 53N
     * Extent: Japan - between 132°E and 138°E
     * Replaces Tokyo / UTM zone 53N (code 3094). Replaced by JGD2011 / UTM zone 53N (code 6690).
     */
    public const EPSG_JGD2000_UTM_ZONE_53N = 'urn:ogc:def:crs:EPSG::3099';

    /**
     * JGD2000 / UTM zone 54N
     * Extent: Japan - between 138°E and 144°E
     * Replaces Tokyo / UTM zone 54N (code 3095). Replaced by JGD2011 / UTM zone 54N (code 6691).
     */
    public const EPSG_JGD2000_UTM_ZONE_54N = 'urn:ogc:def:crs:EPSG::3100';

    /**
     * JGD2000 / UTM zone 55N
     * Extent: Japan - east of 144°E
     * Replaces Tokyo / UTM zone 55N (code 3096). Replaced by JGD2011 / UTM zone 55N (code 6692).
     */
    public const EPSG_JGD2000_UTM_ZONE_55N = 'urn:ogc:def:crs:EPSG::3101';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_I instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_I = 'urn:ogc:def:crs:EPSG::6669';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_II instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_II = 'urn:ogc:def:crs:EPSG::6670';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_III instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_III = 'urn:ogc:def:crs:EPSG::6671';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_IV instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_IV = 'urn:ogc:def:crs:EPSG::6672';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_IX instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_IX = 'urn:ogc:def:crs:EPSG::6677';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_V instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_V = 'urn:ogc:def:crs:EPSG::6673';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_VI instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_VI = 'urn:ogc:def:crs:EPSG::6674';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_VII instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_VII = 'urn:ogc:def:crs:EPSG::6675';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_VIII instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_VIII = 'urn:ogc:def:crs:EPSG::6676';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_X instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_X = 'urn:ogc:def:crs:EPSG::6678';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XI instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_XI = 'urn:ogc:def:crs:EPSG::6679';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XII instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_XII = 'urn:ogc:def:crs:EPSG::6680';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XIII instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_XIII = 'urn:ogc:def:crs:EPSG::6681';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XIV instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_XIV = 'urn:ogc:def:crs:EPSG::6682';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XIX instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_XIX = 'urn:ogc:def:crs:EPSG::6687';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XV instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_XV = 'urn:ogc:def:crs:EPSG::6683';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XVI instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_XVI = 'urn:ogc:def:crs:EPSG::6684';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XVII instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_XVII = 'urn:ogc:def:crs:EPSG::6685';

    /**
     * @deprecated use EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XVIII instead
     */
    public const EPSG_JGD2011_JAPAN_PLANE_RECTANGULAR_CS_XVIII = 'urn:ogc:def:crs:EPSG::6686';

    /**
     * @deprecated use EPSG_JGD2024_UTM_ZONE_51N instead
     */
    public const EPSG_JGD2011_UTM_ZONE_51N = 'urn:ogc:def:crs:EPSG::6688';

    /**
     * @deprecated use EPSG_JGD2024_UTM_ZONE_52N instead
     */
    public const EPSG_JGD2011_UTM_ZONE_52N = 'urn:ogc:def:crs:EPSG::6689';

    /**
     * @deprecated use EPSG_JGD2024_UTM_ZONE_53N instead
     */
    public const EPSG_JGD2011_UTM_ZONE_53N = 'urn:ogc:def:crs:EPSG::6690';

    /**
     * @deprecated use EPSG_JGD2024_UTM_ZONE_54N instead
     */
    public const EPSG_JGD2011_UTM_ZONE_54N = 'urn:ogc:def:crs:EPSG::6691';

    /**
     * @deprecated use EPSG_JGD2024_UTM_ZONE_55N instead
     */
    public const EPSG_JGD2011_UTM_ZONE_55N = 'urn:ogc:def:crs:EPSG::6692';

    /**
     * JGD2024 / Japan Plane Rectangular CS I
     * Extent: Japan - onshore - Kyushu west of approximately 130°E - Nagasaki-ken; islands of Kagoshima-ken between
     * 27°N and 32°N and between 128°18'E and 130°E (between 128°18'E and 30°13'E for Amami islands)
     * Replaces JGD2000 / Japan Plane Rectangular CS I (CRS code 2443) with effect from 21st October 2011. On adoption
     * of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011... to
     * JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_I = 'urn:ogc:def:crs:EPSG::6669';

    /**
     * JGD2024 / Japan Plane Rectangular CS II
     * Extent: Japan - onshore - Kyushu east of approximately 130°E - Fukuoka-ken; Saga-ken; Kumamoto-ken; Oita-ken;
     * Miyazaki-ken; Kagoshima-ken (except for area within Japan Plane Rectangular Coordinate System zone I)
     * Replaces JGD2000 / Japan Plane Rectangular CS II (CRS code 2444) with effect from 21st October 2011. On adoption
     * of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011... to
     * JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_II = 'urn:ogc:def:crs:EPSG::6670';

    /**
     * JGD2024 / Japan Plane Rectangular CS III
     * Extent: Japan - onshore - Honshu west of approximately 133°15'E - Yamaguchi-ken; Shimane-ken; Hiroshima-ken
     * Replaces JGD2000 / Japan Plane Rectangular CS III (CRS code 2445) with effect from 21st October 2011. On
     * adoption of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011...
     * to JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_III = 'urn:ogc:def:crs:EPSG::6671';

    /**
     * JGD2024 / Japan Plane Rectangular CS IV
     * Extent: Japan - onshore - Shikoku - Kagawa-ken; Ehime-ken; Tokushima-ken; Kochi-ken
     * Replaces JGD2000 / Japan Plane Rectangular CS IV (CRS code 2446) with effect from 21st October 2011. On adoption
     * of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011... to
     * JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_IV = 'urn:ogc:def:crs:EPSG::6672';

    /**
     * JGD2024 / Japan Plane Rectangular CS IX
     * Extent: Japan - onshore - Honshu - Tokyo-to. (Excludes offshore island areas of Tokyo-to covered by Japan Plane
     * Rectangular Coordinate System zones XIV, XVIII and XIX)
     * Replaces JGD2000 / Japan Plane Rectangular CS IX (CRS code 2451) with effect from 21st October 2011. On adoption
     * of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011... to
     * JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_IX = 'urn:ogc:def:crs:EPSG::6677';

    /**
     * JGD2024 / Japan Plane Rectangular CS V
     * Extent: Japan - onshore - Honshu between approximately 133°15'E and 135°10'E - Hyogo-ken; Tottori-ken;
     * Okayama-ken
     * Replaces JGD2000 / Japan Plane Rectangular CS V (CRS code 2447) with effect from 21st October 2011. On adoption
     * of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011... to
     * JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_V = 'urn:ogc:def:crs:EPSG::6673';

    /**
     * JGD2024 / Japan Plane Rectangular CS VI
     * Extent: Japan - onshore - Honshu between approximately 135°10'E and 136°45'E - Kyoto-fu; Osaka-fu; Fukui-ken;
     * Shiga-ken; Mie-ken; Nara-ken; Wakayama-ken
     * Replaces JGD2000 / Japan Plane Rectangular CS VI (CRS code 2448) with effect from 21st October 2011. On adoption
     * of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011... to
     * JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_VI = 'urn:ogc:def:crs:EPSG::6674';

    /**
     * JGD2024 / Japan Plane Rectangular CS VII
     * Extent: Japan - onshore - Honshu between approximately 136°15'E and 137°45'E - Ishikawa-ken; Toyama-ken;
     * Gifu-ken; Aichi-ken
     * Replaces JGD2000 / Japan Plane Rectangular CS VII (CRS code 2449) with effect from 21st October 2011. On
     * adoption of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011...
     * to JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_VII = 'urn:ogc:def:crs:EPSG::6675';

    /**
     * JGD2024 / Japan Plane Rectangular CS VIII
     * Extent: Japan - onshore - Honshu between approximately 137°45'E and 139°E - Niigata-ken; Nagano-ken;
     * Yamanashi-ken; Shizuoka-ken
     * Replaces JGD2000 / Japan Plane Rectangular CS VIII (CRS code 2450) with effect from 21st October 2011. On
     * adoption of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011...
     * to JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_VIII = 'urn:ogc:def:crs:EPSG::6676';

    /**
     * JGD2024 / Japan Plane Rectangular CS X
     * Extent: Japan - onshore - Honshu north of 38°N approximately - Aomori-ken; Akita-ken; Yamagata-ken; Iwate-ken;
     * Miyagi-ken
     * Replaces JGD2000 / Japan Plane Rectangular CS X (CRS code 2452) with effect from 21st October 2011. On adoption
     * of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011... to
     * JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_X = 'urn:ogc:def:crs:EPSG::6678';

    /**
     * JGD2024 / Japan Plane Rectangular CS XI
     * Extent: Japan - onshore - Hokkaido west of approximately 141°E - Otaru city; Hakodate city; Date city; Usu-gun
     * and Abuta-gun of Iburi-shicho; Hiyama-shicho; Shiribeshi-shicho; Oshima-shicho
     * Replaces JGD2000 / Japan Plane Rectangular CS XI (CRS code 2453) with effect from 21st October 2011. On adoption
     * of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011... to
     * JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XI = 'urn:ogc:def:crs:EPSG::6679';

    /**
     * JGD2024 / Japan Plane Rectangular CS XII
     * Extent: Japan - onshore - Hokkaido between approximately 141°E and 143°E - Sapporo city; Asahikawa city;
     * Wakkanai city; Rumoi city; Bibai city; Yubari city; Iwamizawa city; Tomakomai city; Muroran city; Shibetsu city;
     * Nayoro city; Ashibetsu city; Akabira city; Mikasa city; Takikawa city; Sunagawa city; Ebetsu city; Chitose city;
     * Utashinai city; Fukagawa city; Monbetsu city; Furano city; Noboribetsu city; Eniwa city; Ishikari-shicho;
     * Monbetsu-gun of Abashiri-shicho; Kamikawa-shicho; Soya-shicho; Hidaka-shicho; Iburi-shicho (except Usu-gun and
     * Abuta-gun); Sorachi-shicho; Rumoi-shicho
     * Replaces JGD2000 / Japan Plane Rectangular CS XII (CRS code 2454) with effect from 21st October 2011. On
     * adoption of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011...
     * to JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XII = 'urn:ogc:def:crs:EPSG::6680';

    /**
     * JGD2024 / Japan Plane Rectangular CS XIII
     * Extent: Japan - onshore - Hokkaido east of approximately 143°E - Kitami city; Obihiro city; Kushiro city;
     * Abashiri city; Nemuro city; Nemuro-shicho; Kushiro-shicho; Abashiri-shicho (except Monbetsu-gun); Tokachi-shicho
     * Replaces JGD2000 / Japan Plane Rectangular CS XIII (CRS code 2455) with effect from 21st October 2011. On
     * adoption of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011...
     * to JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XIII = 'urn:ogc:def:crs:EPSG::6681';

    /**
     * JGD2024 / Japan Plane Rectangular CS XIV
     * Extent: Japan - onshore - Tokyo-to south of 28°N and between 140°30'E and 143°E
     * Replaces JGD2000 / Japan Plane Rectangular CS IV (CRS code 2456) with effect from 21st October 2011. On adoption
     * of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011... to
     * JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XIV = 'urn:ogc:def:crs:EPSG::6682';

    /**
     * JGD2024 / Japan Plane Rectangular CS XIX
     * Extent: Japan - onshore - Tokyo-to south of 28°N and east of 143°E - Minamitori-shima (Marcus Island)
     * Replaces JGD2000 / Japan Plane Rectangular CS XIX (CRS code 2461) with effect from 21st October 2011. On
     * adoption of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011...
     * to JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XIX = 'urn:ogc:def:crs:EPSG::6687';

    /**
     * JGD2024 / Japan Plane Rectangular CS XV
     * Extent: Japan - onshore - Okinawa-ken between 126°E and 130°E
     * Replaces JGD2000 / Japan Plane Rectangular CS XV (CRS code 2457) with effect from 21st October 2011. On adoption
     * of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011... to
     * JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XV = 'urn:ogc:def:crs:EPSG::6683';

    /**
     * JGD2024 / Japan Plane Rectangular CS XVI
     * Extent: Japan - onshore - Okinawa-ken west of 126°E
     * Replaces JGD2000 / Japan Plane Rectangular CS XVI (CRS code 2458) with effect from 21st October 2011. On
     * adoption of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011...
     * to JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XVI = 'urn:ogc:def:crs:EPSG::6684';

    /**
     * JGD2024 / Japan Plane Rectangular CS XVII
     * Extent: Japan - onshore Okinawa-ken east of 130°E
     * Replaces JGD2000 / Japan Plane Rectangular CS XVII (CRS code 2459) with effect from 21st October 2011. On
     * adoption of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011...
     * to JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XVII = 'urn:ogc:def:crs:EPSG::6685';

    /**
     * JGD2024 / Japan Plane Rectangular CS XVIII
     * Extent: Japan - onshore - Tokyo-to south of 28°N and west of 140°30'E
     * Replaces JGD2000 / Japan Plane Rectangular CS XVIII (CRS code 2460) with effect from 21st October 2011. On
     * adoption of JGD2024 (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011...
     * to JGD2024...; there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_JAPAN_PLANE_RECTANGULAR_CS_XVIII = 'urn:ogc:def:crs:EPSG::6686';

    /**
     * JGD2024 / UTM zone 51N
     * Extent: Japan - west of 126°E
     * Replaces JGD2000 / UTM zone 51N (CRS code 3097) with effect from 21st October 2011. On adoption of JGD2024
     * (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011... to JGD2024...;
     * there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_UTM_ZONE_51N = 'urn:ogc:def:crs:EPSG::6688';

    /**
     * JGD2024 / UTM zone 52N
     * Extent: Japan - between 126°E and 132°E
     * Replaces JGD2000 / UTM zone 52N (CRS code 3098) with effect from 21st October 2011. On adoption of JGD2024
     * (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011... to JGD2024...;
     * there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_UTM_ZONE_52N = 'urn:ogc:def:crs:EPSG::6689';

    /**
     * JGD2024 / UTM zone 53N
     * Extent: Japan - between 132°E and 138°E
     * Replaces JGD2000 / UTM zone 53N (CRS code 3099) with effect from 21st October 2011. On adoption of JGD2024
     * (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011... to JGD2024...;
     * there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_UTM_ZONE_53N = 'urn:ogc:def:crs:EPSG::6690';

    /**
     * JGD2024 / UTM zone 54N
     * Extent: Japan - between 138°E and 144°E
     * Replaces JGD2000 / UTM zone 54N (CRS code 3100) with effect from 21st October 2011. On adoption of JGD2024
     * (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011... to JGD2024...;
     * there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_UTM_ZONE_54N = 'urn:ogc:def:crs:EPSG::6691';

    /**
     * JGD2024 / UTM zone 55N
     * Extent: Japan - east of 144°E
     * Replaces JGD2000 / UTM zone 55N (CRS code 3101) with effect from 21st October 2011. On adoption of JGD2024
     * (vertical) with effect from 1st April 2025, the name of this CRS was changed from JGD2011... to JGD2024...;
     * there is no change of definition or of coordinate values.
     */
    public const EPSG_JGD2024_UTM_ZONE_55N = 'urn:ogc:def:crs:EPSG::6692';

    /**
     * Kalianpur 1880 / India zone 0
     * Extent: Pakistan - north of 35°35'N.
     */
    public const EPSG_KALIANPUR_1880_INDIA_ZONE_0 = 'urn:ogc:def:crs:EPSG::24370';

    /**
     * Kalianpur 1880 / India zone I
     * Extent: India - north of 28°N; Pakistan - between 28°N and 35°35'N.
     */
    public const EPSG_KALIANPUR_1880_INDIA_ZONE_I = 'urn:ogc:def:crs:EPSG::24371';

    /**
     * Kalianpur 1880 / India zone IIa
     * Extent: India - onshore between 21°N and 28°N and west of 82°E; Pakistan - onshore south of 28°N.
     */
    public const EPSG_KALIANPUR_1880_INDIA_ZONE_IIA = 'urn:ogc:def:crs:EPSG::24372';

    /**
     * Kalianpur 1880 / India zone IIb
     * Extent: Bangladesh - onshore north of 21°N; India - onshore north of 21°N and east of 82°E; Myanmar (Burma) -
     * north of 21°N.
     */
    public const EPSG_KALIANPUR_1880_INDIA_ZONE_IIB = 'urn:ogc:def:crs:EPSG::24382';

    /**
     * Kalianpur 1880 / India zone IIIa
     * Extent: India - onshore between 15°N and 21°N.
     */
    public const EPSG_KALIANPUR_1880_INDIA_ZONE_IIIA = 'urn:ogc:def:crs:EPSG::24373';

    /**
     * Kalianpur 1880 / India zone IVa
     * Extent: India - mainland onshore south of 15°N.
     */
    public const EPSG_KALIANPUR_1880_INDIA_ZONE_IVA = 'urn:ogc:def:crs:EPSG::24374';

    /**
     * Kalianpur 1937 / India zone IIb
     * Extent: Bangladesh - onshore
     * Used by Survey of Bangladesh since metrication to end of 1994. Metric conversion applies A.R.Clarke's Indian
     * foot-British foot ratio of 0.99999566 and Benoit's 1895 British inch-metre ratio of 39.370115 rounded as Ind ft
     * = 0.30479841m exactly.
     */
    public const EPSG_KALIANPUR_1937_INDIA_ZONE_IIB = 'urn:ogc:def:crs:EPSG::24375';

    /**
     * Kalianpur 1937 / UTM zone 45N
     * Extent: Bangladesh - onshore west of 90°E.
     */
    public const EPSG_KALIANPUR_1937_UTM_ZONE_45N = 'urn:ogc:def:crs:EPSG::24305';

    /**
     * Kalianpur 1937 / UTM zone 46N
     * Extent: Bangladesh - onshore east of 90°E.
     */
    public const EPSG_KALIANPUR_1937_UTM_ZONE_46N = 'urn:ogc:def:crs:EPSG::24306';

    /**
     * Kalianpur 1962 / India zone I
     * Extent: Pakistan - between 28°N and 35°35'N
     * Used by Pakistan since metrication. Metric conversion applies A.R.Clarke's Indian foot-British foot ratio of
     * 0.99999566 and J.S.Clark's 1865 British inch-metre ratio of 39.369971 rounded by G.Bomford with slight error as
     * Ind ft = 0.3047996m exactly.
     */
    public const EPSG_KALIANPUR_1962_INDIA_ZONE_I = 'urn:ogc:def:crs:EPSG::24376';

    /**
     * Kalianpur 1962 / India zone IIa
     * Extent: Pakistan - onshore south of 28°N
     * Used by Pakistan since metrication. Metric conversion applies A.R.Clarke's Indian foot-British foot ratio of
     * 0.99999566 and J.S.Clark's 1865 British inch-metre ratio of 39.369971 rounded by G.Bomford with slight error as
     * Ind ft = 0.3047996m exactly.
     */
    public const EPSG_KALIANPUR_1962_INDIA_ZONE_IIA = 'urn:ogc:def:crs:EPSG::24377';

    /**
     * Kalianpur 1962 / UTM zone 41N
     * Extent: Pakistan - onshore west of 66°E.
     */
    public const EPSG_KALIANPUR_1962_UTM_ZONE_41N = 'urn:ogc:def:crs:EPSG::24311';

    /**
     * Kalianpur 1962 / UTM zone 42N
     * Extent: Pakistan - onshore between 66°E and 72°E.
     */
    public const EPSG_KALIANPUR_1962_UTM_ZONE_42N = 'urn:ogc:def:crs:EPSG::24312';

    /**
     * Kalianpur 1962 / UTM zone 43N
     * Extent: Pakistan - east of 72°E.
     */
    public const EPSG_KALIANPUR_1962_UTM_ZONE_43N = 'urn:ogc:def:crs:EPSG::24313';

    /**
     * Kalianpur 1975 / India zone I
     * Extent: India - north of 28°N
     * Used by India since metrication. Metric conversion applies A.R.Clarke's Indian foot-British foot ratio of
     * 0.99999566 and J.S.Clark's 1865 British inch-metre ratio of 39.369971 rounded as 1 Ind ft = 0.3047995m exactly.
     */
    public const EPSG_KALIANPUR_1975_INDIA_ZONE_I = 'urn:ogc:def:crs:EPSG::24378';

    /**
     * Kalianpur 1975 / India zone IIa
     * Extent: India - onshore between 21°N and 28°N and west of 82°E
     * Used by India since metrication. Metric conversion applies A.R.Clarke's Indian foot-British foot ratio of
     * 0.99999566 and J.S.Clark's 1865 British inch-metre ratio of 39.369971 rounded as 1 Ind ft = 0.3047995m exactly.
     */
    public const EPSG_KALIANPUR_1975_INDIA_ZONE_IIA = 'urn:ogc:def:crs:EPSG::24379';

    /**
     * Kalianpur 1975 / India zone IIb
     * Extent: India - onshore north of 21°N and east of 82°E
     * Used by India since metrication. Metric conversion applies A.R.Clarke's Indian foot-British foot ratio of
     * 0.99999566 and J.S.Clark's 1865 British inch-metre ratio of 39.369971 rounded as 1 Ind ft = 0.3047995m exactly.
     */
    public const EPSG_KALIANPUR_1975_INDIA_ZONE_IIB = 'urn:ogc:def:crs:EPSG::24380';

    /**
     * Kalianpur 1975 / India zone IIIa
     * Extent: India - onshore between 15°N and 21°N
     * Used by India since metrication. Metric conversion applies A.R.Clarke's Indian foot-British foot ratio of
     * 0.99999566 and J.S.Clark's 1865 British inch-metre ratio of 39.369971 rounded as 1 Ind ft = 0.3047995m exactly.
     */
    public const EPSG_KALIANPUR_1975_INDIA_ZONE_IIIA = 'urn:ogc:def:crs:EPSG::24381';

    /**
     * Kalianpur 1975 / India zone IVa
     * Extent: India - mainland onshore south of 15°N
     * Used by India since metrication. Metric conversion applies A.R.Clarke's Indian foot-British foot ratio of
     * 0.99999566 and J.S.Clark's 1865 British inch-metre ratio of 39.369971 rounded as 1 Ind ft = 0.3047995m exactly.
     */
    public const EPSG_KALIANPUR_1975_INDIA_ZONE_IVA = 'urn:ogc:def:crs:EPSG::24383';

    /**
     * Kalianpur 1975 / UTM zone 42N
     * Extent: India - onshore west of 72°E.
     */
    public const EPSG_KALIANPUR_1975_UTM_ZONE_42N = 'urn:ogc:def:crs:EPSG::24342';

    /**
     * Kalianpur 1975 / UTM zone 43N
     * Extent: India - mainland onshore between 72°E and 78°E.
     */
    public const EPSG_KALIANPUR_1975_UTM_ZONE_43N = 'urn:ogc:def:crs:EPSG::24343';

    /**
     * Kalianpur 1975 / UTM zone 44N
     * Extent: India - onshore between 78°E and 84°E.
     */
    public const EPSG_KALIANPUR_1975_UTM_ZONE_44N = 'urn:ogc:def:crs:EPSG::24344';

    /**
     * Kalianpur 1975 / UTM zone 45N
     * Extent: India - onshore between 84°E and 90°E.
     */
    public const EPSG_KALIANPUR_1975_UTM_ZONE_45N = 'urn:ogc:def:crs:EPSG::24345';

    /**
     * Kalianpur 1975 / UTM zone 46N
     * Extent: India - mainland onshore between 90°E and 96°E.
     */
    public const EPSG_KALIANPUR_1975_UTM_ZONE_46N = 'urn:ogc:def:crs:EPSG::24346';

    /**
     * Kalianpur 1975 / UTM zone 47N
     * Extent: India - east of 96°E.
     */
    public const EPSG_KALIANPUR_1975_UTM_ZONE_47N = 'urn:ogc:def:crs:EPSG::24347';

    /**
     * Kandawala / Sri Lanka Grid
     * Extent: Sri Lanka - onshore.
     */
    public const EPSG_KANDAWALA_SRI_LANKA_GRID = 'urn:ogc:def:crs:EPSG::5234';

    /**
     * Karbala 1979 / Iraq National Grid
     * Extent: Iraq - onshore.
     */
    public const EPSG_KARBALA_1979_IRAQ_NATIONAL_GRID = 'urn:ogc:def:crs:EPSG::6646';

    /**
     * Karbala 1979 / UTM zone 37N
     * Extent: Iraq - west of 42°E
     * Replaces Nahrwan 1934 / UTM zone 37N (CRS code 7005). Replaced by IGRS / UTM zone 37N (CRS code 3890). At time
     * of record population, information regarding usage within oil sector is not available.
     */
    public const EPSG_KARBALA_1979_UTM_ZONE_37N = 'urn:ogc:def:crs:EPSG::3391';

    /**
     * Karbala 1979 / UTM zone 38N
     * Extent: Iraq - between 42°E and 48°E
     * Replaces Nahrwan 1934 / UTM zone 38N (projCRS code 7006). Replaced by IGRS / UTM zone 38N (CRS code 3891). At
     * time of record population, information regarding usage within oil sector is not available.
     */
    public const EPSG_KARBALA_1979_UTM_ZONE_38N = 'urn:ogc:def:crs:EPSG::3392';

    /**
     * Karbala 1979 / UTM zone 39N
     * Extent: Iraq - onshore east of 48°E
     * Replaces Nahrwan 1934 / UTM zone 39N (projCRS code 7007). Replaced by IGRS / UTM zone 39N (CRS code 3892). At
     * time of record population, information regarding usage within oil sector is not available.
     */
    public const EPSG_KARBALA_1979_UTM_ZONE_39N = 'urn:ogc:def:crs:EPSG::3393';

    /**
     * Kasai 1953 / Congo TM zone 22
     * Extent: The Democratic Republic of the Congo (Zaire) - adjacent to 6th parallel south traverse between 21°30'E
     * and 23°E.
     */
    public const EPSG_KASAI_1953_CONGO_TM_ZONE_22 = 'urn:ogc:def:crs:EPSG::3316';

    /**
     * Kasai 1953 / Congo TM zone 24
     * Extent: The Democratic Republic of the Congo (Zaire) - adjacent to 6th parallel south traverse between 23°E and
     * 25°E.
     */
    public const EPSG_KASAI_1953_CONGO_TM_ZONE_24 = 'urn:ogc:def:crs:EPSG::3317';

    /**
     * Katanga 1955 / Katanga Gauss zone A
     * Extent: The Democratic Republic of the Congo (Zaire) - Katanga east of 28°30'E.
     */
    public const EPSG_KATANGA_1955_KATANGA_GAUSS_ZONE_A = 'urn:ogc:def:crs:EPSG::3986';

    /**
     * Katanga 1955 / Katanga Gauss zone B
     * Extent: The Democratic Republic of the Congo (Zaire) - Katanga between 26°30'E and 29°30'E.
     */
    public const EPSG_KATANGA_1955_KATANGA_GAUSS_ZONE_B = 'urn:ogc:def:crs:EPSG::3987';

    /**
     * Katanga 1955 / Katanga Gauss zone C
     * Extent: The Democratic Republic of the Congo (Zaire) - Katanga between 24°30'E and 27°30'E.
     */
    public const EPSG_KATANGA_1955_KATANGA_GAUSS_ZONE_C = 'urn:ogc:def:crs:EPSG::3988';

    /**
     * Katanga 1955 / Katanga Gauss zone D
     * Extent: The Democratic Republic of the Congo (Zaire) - Katanga west of 25°30'E.
     */
    public const EPSG_KATANGA_1955_KATANGA_GAUSS_ZONE_D = 'urn:ogc:def:crs:EPSG::3989';

    /**
     * Katanga 1955 / Katanga Lambert
     * Extent: The Democratic Republic of the Congo (Zaire) - Katanga.
     */
    public const EPSG_KATANGA_1955_KATANGA_LAMBERT = 'urn:ogc:def:crs:EPSG::4415';

    /**
     * Kertau 1968 / Johor Grid
     * Extent: Malaysia - Peninsular Malaysia - Johor
     * Replaced by GDM2000 / Johor Grid (CRS code 3377).
     */
    public const EPSG_KERTAU_1968_JOHOR_GRID = 'urn:ogc:def:crs:EPSG::4390';

    /**
     * Kertau 1968 / Kedah and Perlis Grid
     * Extent: Malaysia - Peninsular Malaysia - Kedah and Perlis
     * Replaced by GDM2000 / Kedah and Perlis Grid (CRS code 3383).
     */
    public const EPSG_KERTAU_1968_KEDAH_AND_PERLIS_GRID = 'urn:ogc:def:crs:EPSG::4396';

    /**
     * Kertau 1968 / Kelantan Grid
     * Extent: Malaysia - Peninsular Malaysia - Kelantan
     * Replaced by GDM2000 / Kelantan Grid (CRS code 3385).
     */
    public const EPSG_KERTAU_1968_KELANTAN_GRID = 'urn:ogc:def:crs:EPSG::4398';

    /**
     * Kertau 1968 / Pahang Grid
     * Extent: Malaysia - Peninsular Malaysia - Pahang
     * Replaced by GDM2000 / Pahang Grid (CRS code 3379).
     */
    public const EPSG_KERTAU_1968_PAHANG_GRID = 'urn:ogc:def:crs:EPSG::4392';

    /**
     * Kertau 1968 / Perak Revised Grid
     * Extent: Malaysia - Peninsular Malaysia - Perak
     * Replaces Kertau 1968 / Perak Grid. Replaced by GDM2000 / Perak Grid (CRS code 3384).
     */
    public const EPSG_KERTAU_1968_PERAK_REVISED_GRID = 'urn:ogc:def:crs:EPSG::4397';

    /**
     * Kertau 1968 / Pinang Grid
     * Extent: Malaysia - Peninsular Malaysia - Pulau Pinang - Pinang (Penang) Island and Seberang Perai (Province
     * Wellesley)
     * Replaced by GDM2000 / Pinang Grid (CRS code 3382).
     */
    public const EPSG_KERTAU_1968_PINANG_GRID = 'urn:ogc:def:crs:EPSG::4395';

    /**
     * Kertau 1968 / Selangor Grid
     * Extent: Malaysia - Peninsular Malaysia - Selangor
     * Replaced by GDM2000 / Selangor Grid (CRS code 3380).
     */
    public const EPSG_KERTAU_1968_SELANGOR_GRID = 'urn:ogc:def:crs:EPSG::4393';

    /**
     * Kertau 1968 / Sembilan and Melaka Grid
     * Extent: Malaysia - Peninsular Malaysia - Negeri Sembilan and Melaka
     * Replaced by GDM2000 / Sembilan and Melaka Grid (CRS code 3378).
     */
    public const EPSG_KERTAU_1968_SEMBILAN_AND_MELAKA_GRID = 'urn:ogc:def:crs:EPSG::4391';

    /**
     * Kertau 1968 / Singapore Grid
     * Extent: Singapore
     * For cadastral purposes, replaced by SVY21 / Singapore TM (CRS code 3414) from August 2004.
     */
    public const EPSG_KERTAU_1968_SINGAPORE_GRID = 'urn:ogc:def:crs:EPSG::24500';

    /**
     * Kertau 1968 / Terengganu Grid
     * Extent: Malaysia - Peninsular Malaysia - Terengganu
     * Replaced by GDM2000 / Terengganu Grid (CRS code 3381).
     */
    public const EPSG_KERTAU_1968_TERENGGANU_GRID = 'urn:ogc:def:crs:EPSG::4394';

    /**
     * Kertau 1968 / UTM zone 47N
     * Extent: Malaysia - Peninsular Malaysia - onshore west of 102°E.
     */
    public const EPSG_KERTAU_1968_UTM_ZONE_47N = 'urn:ogc:def:crs:EPSG::24547';

    /**
     * Kertau 1968 / UTM zone 48N
     * Extent: Malaysia - onshore Peninsular Malaysia east of 102°E and offshore east coast.
     */
    public const EPSG_KERTAU_1968_UTM_ZONE_48N = 'urn:ogc:def:crs:EPSG::24548';

    /**
     * Kertau (RSO) / RSO Malaya (ch)
     * Extent: Malaysia - Peninsular Malaysia - onshore
     * See Kertau (RSO) / RSO Malaya (m) (CRS code 3168) for metric equivalent. Replaced by GDM2000 / Peninsula RSO
     * (CRS code 3375).
     */
    public const EPSG_KERTAU_RSO_RSO_MALAYA_CH = 'urn:ogc:def:crs:EPSG::3167';

    /**
     * Kertau (RSO) / RSO Malaya (m)
     * Extent: Malaysia - Peninsular Malaysia - onshore
     * Adopts metric conversion of 0.914398 metres per yard. See Kertau (RSO) / RSO Malaya (ch) (CRS code 3168) for
     * Imperial version. Replaced by GDM2000 / Peninsula RSO (CRS code 3375).
     */
    public const EPSG_KERTAU_RSO_RSO_MALAYA_M = 'urn:ogc:def:crs:EPSG::3168';

    /**
     * KGD2002 / Central Belt
     * Extent: Republic of Korea (South Korea) - between 126°E and 128°E - mainland and nearshore
     * Introduced 2003, withdrawn 2009-12-31. Replaces Korean 1985 / Central Belt (CRS code 2097) and Korean 1985 /
     * Modified Central Belt (CRS code 5174). Replaced by KGD2002 / Central Belt 2010 (CRS code 5186).
     */
    public const EPSG_KGD2002_CENTRAL_BELT = 'urn:ogc:def:crs:EPSG::5181';

    /**
     * KGD2002 / Central Belt 2010
     * Extent: Republic of Korea (South Korea) - onshore between 126°E and 128°E
     * Legally mandated CRS from 2010-01-01. Replaces Korean 1985 / Central Belt, Central Belt Jeju, Modified Central
     * Belt, Modified Central Belt Jeju (CRS codes 2097, 5168, 5174 and 5175) and KGD2002 / Central Belt and Central
     * Belt Jeju (CRS codes 5181-82).
     */
    public const EPSG_KGD2002_CENTRAL_BELT_2010 = 'urn:ogc:def:crs:EPSG::5186';

    /**
     * KGD2002 / Central Belt Jeju
     * Extent: Republic of Korea (South Korea) - between 126°E and 128°E - Jeju island onshore
     * Introduced 2003, withdrawn 2009-12-31. Replaces Korean 1985 / Central Belt Jeju (CRS code 5168) and Korean 1985
     * / Modified Central Belt Jeju (CRS code 5175). Replaced by KGD2002 / Central Belt 2010 (CRS code 5186).
     */
    public const EPSG_KGD2002_CENTRAL_BELT_JEJU = 'urn:ogc:def:crs:EPSG::5182';

    /**
     * KGD2002 / East Belt
     * Extent: Republic of Korea (South Korea) - onshore between 128°E and 130°E
     * Introduced 2003, withdrawn 2009-12-31. Replaces Korean 1985 / East Belt (CRS code 2096) and Korean 1985 /
     * Modified East Belt (CRS code 5176). Replaced by KGD2002 / East Belt 2010 (CRS code 5187).
     */
    public const EPSG_KGD2002_EAST_BELT = 'urn:ogc:def:crs:EPSG::5183';

    /**
     * KGD2002 / East Belt 2010
     * Extent: Republic of Korea (South Korea) - onshore between 128°E and 130°E
     * Legally mandated CRS from 2010-01-01. Replaces Korean 1985 / East Belt (CRS code 2096), Korean 1985 / Modified
     * East Belt (CRS code 5176) and KGD2002 / East Belt (CRS code 5183).
     */
    public const EPSG_KGD2002_EAST_BELT_2010 = 'urn:ogc:def:crs:EPSG::5187';

    /**
     * KGD2002 / East Sea Belt
     * Extent: Republic of Korea (South Korea) - onshore between 130°E and 132°E
     * Introduced 2003, withdrawn 2009-12-31. Replaces Korean 1985 / East Sea Belt (CRS code 5167) and Korean 1985 /
     * Modified East Sea Belt (CRS code 5177). Replaced by KGD2002 / East Sea Belt 2010 (CRS code 5188).
     */
    public const EPSG_KGD2002_EAST_SEA_BELT = 'urn:ogc:def:crs:EPSG::5184';

    /**
     * KGD2002 / East Sea Belt 2010
     * Extent: Republic of Korea (South Korea) - onshore between 130°E and 132°E
     * Legally mandated CRS from 2010-01-01. Replaces Korean 1985 / East Sea Belt (CRS code 5167), Korean 1985 /
     * Modified East Sea Belt (CRS code 5177) and KGD2002 / East Sea Belt (CRS code 5184).
     */
    public const EPSG_KGD2002_EAST_SEA_BELT_2010 = 'urn:ogc:def:crs:EPSG::5188';

    /**
     * KGD2002 / Unified CS
     * Extent: Republic of Korea (South Korea)
     * Replaces Korean 1985 / Unified CS (CRS code 5178) from 2010.
     */
    public const EPSG_KGD2002_UNIFIED_CS = 'urn:ogc:def:crs:EPSG::5179';

    /**
     * KGD2002 / West Belt
     * Extent: Republic of Korea (South Korea) - onshore between 124°E and 126°E
     * Introduced 2003, withdrawn 2009-12-31. Replaces Korean 1985 / West Belt (CRS code 2098) and Korean 1985 /
     * Modified West Belt (CRS code 5173). Replaced by KGD2002 / West Belt 2010 (CRS code 5185).
     */
    public const EPSG_KGD2002_WEST_BELT = 'urn:ogc:def:crs:EPSG::5180';

    /**
     * KGD2002 / West Belt 2010
     * Extent: Republic of Korea (South Korea) - onshore between 124°E and 126°E
     * Legally mandated CRS from 2010-01-01. Replaces Korean 1985 / West Belt (CRS code 2098), Korean 1985 / Modified
     * West Belt (CRS code 5173) and KGD2002 / West Belt (CRS code 5180).
     */
    public const EPSG_KGD2002_WEST_BELT_2010 = 'urn:ogc:def:crs:EPSG::5185';

    /**
     * KKJ / Finland Uniform Coordinate System
     * Extent: Finland - onshore between 25°30'E and 28°30'E, Finland - onshore
     * Known as Uniform Coordinate System (YKJ) when used over all country and also as Basic Coordinate System zone 3
     * at larger scales.
     */
    public const EPSG_KKJ_FINLAND_UNIFORM_COORDINATE_SYSTEM = 'urn:ogc:def:crs:EPSG::2393';

    /**
     * KKJ / Finland zone 0
     * Extent: Finland - onshore west of 19°30'E.
     */
    public const EPSG_KKJ_FINLAND_ZONE_0 = 'urn:ogc:def:crs:EPSG::3386';

    /**
     * KKJ / Finland zone 1
     * Extent: Finland - onshore between 19°30'E and 22°30'E.
     */
    public const EPSG_KKJ_FINLAND_ZONE_1 = 'urn:ogc:def:crs:EPSG::2391';

    /**
     * KKJ / Finland zone 2
     * Extent: Finland - onshore between 22°30'E and 25°30'E.
     */
    public const EPSG_KKJ_FINLAND_ZONE_2 = 'urn:ogc:def:crs:EPSG::2392';

    /**
     * KKJ / Finland zone 4
     * Extent: Finland - between 28°30'E and 31°30'E.
     */
    public const EPSG_KKJ_FINLAND_ZONE_4 = 'urn:ogc:def:crs:EPSG::2394';

    /**
     * KKJ / Finland zone 5
     * Extent: Finland - east of 31°30'E.
     */
    public const EPSG_KKJ_FINLAND_ZONE_5 = 'urn:ogc:def:crs:EPSG::3387';

    /**
     * KK reconstruction east-orientated
     * Extent: Denmark - onshore - Copenhagen and surrounding area
     * Reconstruction defined through transformation ETRS89 to KK-IRF (1) and map projection GS LCC (codes 10267 and
     * 10257) to emulate the historic Københavns Kommunes CRS but with axis direction flip: W (KK) = E (KK e-o) * -1,
     * N (KK) = N (KK e-o).
     */
    public const EPSG_KK_RECONSTRUCTION_EAST_ORIENTATED = 'urn:ogc:def:crs:EPSG::10266';

    /**
     * KOC Lambert
     * Extent: Kuwait - onshore
     * Used by KOC for exploration but not engineering (see Ain el Abd / UTM zone 38N, code 20438).
     */
    public const EPSG_KOC_LAMBERT = 'urn:ogc:def:crs:EPSG::24600';

    /**
     * Korean 1985 / Central Belt
     * Extent: Republic of Korea (South Korea) - between 126°E and 128°E - mainland and nearshore
     * Replaces Tokyo 1892 / Korea Central Belt (CRS code 5170). Although it was intended that the grids were for most
     * practical purposes coincident, a 10.405" (250m) longitude offset was introduced. Replaced by Korean 1985 /
     * Modified Central Belt (code 5174).
     */
    public const EPSG_KOREAN_1985_CENTRAL_BELT = 'urn:ogc:def:crs:EPSG::2097';

    /**
     * Korean 1985 / Central Belt Jeju
     * Extent: Republic of Korea (South Korea) - between 126°E and 128°E - Jeju island onshore
     * Introduced to replace Korean 1985 / Central Belt (CRS code 2097) on Jeju to avoid negative northing coordinates.
     * Replaced by Korean 1985 / Modified Central Belt Jeju (code 5175).
     */
    public const EPSG_KOREAN_1985_CENTRAL_BELT_JEJU = 'urn:ogc:def:crs:EPSG::5168';

    /**
     * Korean 1985 / East Belt
     * Extent: Republic of Korea (South Korea) - onshore between 128°E and 130°E
     * Replaces Tokyo 1892 / Korea East Belt (CRS code 5171). Although it was intended that the grids were for most
     * practical purposes coincident, a 10.405" (250m) longitude offset was introduced. Replaced by Korean 1985 /
     * Modified East Belt (CRS code 5176).
     */
    public const EPSG_KOREAN_1985_EAST_BELT = 'urn:ogc:def:crs:EPSG::2096';

    /**
     * Korean 1985 / East Sea Belt
     * Extent: Republic of Korea (South Korea) - onshore between 130°E and 132°E
     * Replaces Tokyo 1892 / Korea East Sea Belt (CRS code 5172). Although it was intended that the grids were for most
     * practical purposes coincident a 10.405" (250m) longitude offset was introduced. Replaced by Korean 1985 /
     * Modified East Sea Belt (code 5177).
     */
    public const EPSG_KOREAN_1985_EAST_SEA_BELT = 'urn:ogc:def:crs:EPSG::5167';

    /**
     * Korean 1985 / Modified Central Belt
     * Extent: Republic of Korea (South Korea) - between 126°E and 128°E - mainland and nearshore
     * Unofficial system replacing Korean 1985 / Central Belt (code 2097) to correct 10.405" longitude difference and
     * make grid for most practical purposes coincident with Tokyo 1892 / Central Belt (code 5170). Replaced by KGD2002
     * / Central Belt (code 5181).
     */
    public const EPSG_KOREAN_1985_MODIFIED_CENTRAL_BELT = 'urn:ogc:def:crs:EPSG::5174';

    /**
     * Korean 1985 / Modified Central Belt Jeju
     * Extent: Republic of Korea (South Korea) - between 126°E and 128°E - Jeju island onshore
     * Unofficial system replacing Korean 1985 / Central Belt Jeju (code 5168) to correct 10.405" longitude difference.
     * Replaced by KGD2002 / Central Belt Jeju (code 5182).
     */
    public const EPSG_KOREAN_1985_MODIFIED_CENTRAL_BELT_JEJU = 'urn:ogc:def:crs:EPSG::5175';

    /**
     * Korean 1985 / Modified East Belt
     * Extent: Republic of Korea (South Korea) - onshore between 128°E and 130°E
     * Unofficial system replacing Korean 1985 / East Belt (code 2096) to correct 10.405" longitude difference and make
     * grid for most practical purposes coincident with Tokyo 1892 / East Belt (code 5171). Replaced by KGD2002 / East
     * Belt (code 5183).
     */
    public const EPSG_KOREAN_1985_MODIFIED_EAST_BELT = 'urn:ogc:def:crs:EPSG::5176';

    /**
     * Korean 1985 / Modified East Sea Belt
     * Extent: Republic of Korea (South Korea) - onshore between 130°E and 132°E
     * Unofficial system replacing Korean 1985 / E Sea Belt (code 5167) to correct 10.405" longitude difference and
     * make grid for most practical purposes coincident with Tokyo 1892 / E Sea Belt (code 5172). Replaced by KGD2002 /
     * East Sea Belt (code 5184).
     */
    public const EPSG_KOREAN_1985_MODIFIED_EAST_SEA_BELT = 'urn:ogc:def:crs:EPSG::5177';

    /**
     * Korean 1985 / Modified West Belt
     * Extent: Republic of Korea (South Korea) - onshore between 124°E and 126°E
     * Unofficial system replacing Korean 1985 / West Belt (code 2098) to correct 10.405" longitude difference and make
     * grid for most practical purposes coincident with Tokyo 1892 / West Belt (code 5169). Replaced by KGD2002 / West
     * Belt (code 5180).
     */
    public const EPSG_KOREAN_1985_MODIFIED_WEST_BELT = 'urn:ogc:def:crs:EPSG::5173';

    /**
     * Korean 1985 / Unified CS
     * Extent: Republic of Korea (South Korea) - onshore
     * Introduced in 2004. From 2010 replaced by KGD2002 / Unified CS (CRS code 5179).
     */
    public const EPSG_KOREAN_1985_UNIFIED_CS = 'urn:ogc:def:crs:EPSG::5178';

    /**
     * Korean 1985 / West Belt
     * Extent: Republic of Korea (South Korea) - onshore between 124°E and 126°E
     * Replaces Tokyo 1892 / Korea West Belt (CRS code 5169). Although it was intended that the grids were for most
     * practical purposes coincident, a 10.405" (250m) longitude offset was introduced. Replaced by Korean 1985 /
     * Modified West Belt (CRS code 5173).
     */
    public const EPSG_KOREAN_1985_WEST_BELT = 'urn:ogc:def:crs:EPSG::2098';

    /**
     * @deprecated use EPSG_KGD2002_CENTRAL_BELT instead
     */
    public const EPSG_KOREA_2000_CENTRAL_BELT = 'urn:ogc:def:crs:EPSG::5181';

    /**
     * @deprecated use EPSG_KGD2002_CENTRAL_BELT_2010 instead
     */
    public const EPSG_KOREA_2000_CENTRAL_BELT_2010 = 'urn:ogc:def:crs:EPSG::5186';

    /**
     * @deprecated use EPSG_KGD2002_CENTRAL_BELT_JEJU instead
     */
    public const EPSG_KOREA_2000_CENTRAL_BELT_JEJU = 'urn:ogc:def:crs:EPSG::5182';

    /**
     * @deprecated use EPSG_KGD2002_EAST_BELT instead
     */
    public const EPSG_KOREA_2000_EAST_BELT = 'urn:ogc:def:crs:EPSG::5183';

    /**
     * @deprecated use EPSG_KGD2002_EAST_BELT_2010 instead
     */
    public const EPSG_KOREA_2000_EAST_BELT_2010 = 'urn:ogc:def:crs:EPSG::5187';

    /**
     * @deprecated use EPSG_KGD2002_EAST_SEA_BELT instead
     */
    public const EPSG_KOREA_2000_EAST_SEA_BELT = 'urn:ogc:def:crs:EPSG::5184';

    /**
     * @deprecated use EPSG_KGD2002_EAST_SEA_BELT_2010 instead
     */
    public const EPSG_KOREA_2000_EAST_SEA_BELT_2010 = 'urn:ogc:def:crs:EPSG::5188';

    /**
     * @deprecated use EPSG_KGD2002_UNIFIED_CS instead
     */
    public const EPSG_KOREA_2000_UNIFIED_CS = 'urn:ogc:def:crs:EPSG::5179';

    /**
     * @deprecated use EPSG_KGD2002_WEST_BELT instead
     */
    public const EPSG_KOREA_2000_WEST_BELT = 'urn:ogc:def:crs:EPSG::5180';

    /**
     * @deprecated use EPSG_KGD2002_WEST_BELT_2010 instead
     */
    public const EPSG_KOREA_2000_WEST_BELT_2010 = 'urn:ogc:def:crs:EPSG::5185';

    /**
     * @deprecated use EPSG_ETRS89_XKX_KOSOVAREF01_BALKANS_ZONE_7 instead
     */
    public const EPSG_KOSOVAREF01_BALKANS_ZONE_7 = 'urn:ogc:def:crs:EPSG::9141';

    /**
     * Kousseri / UTM zone 33N
     * Extent: Cameroon - N'Djamena area.
     */
    public const EPSG_KOUSSERI_UTM_ZONE_33N = 'urn:ogc:def:crs:EPSG::2313';

    /**
     * KSA-GRF17 / UTM zone 36N
     * Extent: Saudi Arabia - west of 36°E
     * Unified national system replacing Ain el Abd / UTM zone 36N (CRS code 20436) and MTRF-2000 / UTM zone 36N (CRS
     * code 8836) from 2018.
     */
    public const EPSG_KSA_GRF17_UTM_ZONE_36N = 'urn:ogc:def:crs:EPSG::9356';

    /**
     * KSA-GRF17 / UTM zone 37N
     * Extent: Saudi Arabia - between 36°E and 42°E
     * Unified national system replacing Ain el Abd / UTM zone 37N (CRS code 20437) and MTRF-2000 / UTM zone 37N (CRS
     * code 8837) from 2018.
     */
    public const EPSG_KSA_GRF17_UTM_ZONE_37N = 'urn:ogc:def:crs:EPSG::9357';

    /**
     * KSA-GRF17 / UTM zone 38N
     * Extent: Saudi Arabia - between of 42°E and 48°E
     * Unified national system replacing Ain el Abd / UTM zone 38N (CRS code 20438) and MTRF-2000 / UTM zone 38N (CRS
     * code 8838) from 2018.
     */
    public const EPSG_KSA_GRF17_UTM_ZONE_38N = 'urn:ogc:def:crs:EPSG::9358';

    /**
     * KSA-GRF17 / UTM zone 39N
     * Extent: Saudi Arabia - between 48°E and 54°E
     * Unified national system replacing Ain el Abd / UTM zone 39N (CRS code 20439) and MTRF-2000 / UTM zone 39N (CRS
     * code 8839) from 2018.
     */
    public const EPSG_KSA_GRF17_UTM_ZONE_39N = 'urn:ogc:def:crs:EPSG::9359';

    /**
     * KSA-GRF17 / UTM zone 40N
     * Extent: Saudi Arabia - east of 54°E
     * Unified national system replacing Ain el Abd / UTM zone 40N (CRS code 20440) and MTRF-2000 / UTM zone 40N (CRS
     * code 8840) from 2018.
     */
    public const EPSG_KSA_GRF17_UTM_ZONE_40N = 'urn:ogc:def:crs:EPSG::9360';

    /**
     * KUDAMS / KTM
     * Extent: Kuwait - Kuwait City.
     */
    public const EPSG_KUDAMS_KTM = 'urn:ogc:def:crs:EPSG::31901';

    /**
     * Kyrg-06 / zone 1
     * Extent: Kyrgyzstan - west of 70°01'E
     * In use from October 2010.
     */
    public const EPSG_KYRG_06_ZONE_1 = 'urn:ogc:def:crs:EPSG::7692';

    /**
     * Kyrg-06 / zone 2
     * Extent: Kyrgyzstan - between 70°01'E and 73°01'E
     * In use from October 2010.
     */
    public const EPSG_KYRG_06_ZONE_2 = 'urn:ogc:def:crs:EPSG::7693';

    /**
     * Kyrg-06 / zone 3
     * Extent: Kyrgyzstan - between 73°01'E and 76°01'E
     * In use from October 2010.
     */
    public const EPSG_KYRG_06_ZONE_3 = 'urn:ogc:def:crs:EPSG::7694';

    /**
     * Kyrg-06 / zone 4
     * Extent: Kyrgyzstan - between 76°01'E and 79°01'E
     * In use from October 2010.
     */
    public const EPSG_KYRG_06_ZONE_4 = 'urn:ogc:def:crs:EPSG::7695';

    /**
     * Kyrg-06 / zone 5
     * Extent: Kyrgyzstan - east of 79°01'E
     * In use from October 2010.
     */
    public const EPSG_KYRG_06_ZONE_5 = 'urn:ogc:def:crs:EPSG::7696';

    /**
     * Lake / Maracaibo Grid
     * Extent: Venezuela - Maracaibo area, in lake
     * Grid coordinates are (200000 200000) at Maracaibo Cathedral (10°38'34.678"N, 71°36'20.224"W; Lake datum). Used
     * for Lake triangulation coordinate listing.
     */
    public const EPSG_LAKE_MARACAIBO_GRID = 'urn:ogc:def:crs:EPSG::2102';

    /**
     * Lake / Maracaibo Grid M1
     * Extent: Venezuela - Maracaibo area, in lake
     * Grid coordinates are (0 0) at Maracaibo Cathedral (10°38'34.678"N, 71°36'20.224"W; Lake datum). Used by
     * Creole; MGO and Sun.
     */
    public const EPSG_LAKE_MARACAIBO_GRID_M1 = 'urn:ogc:def:crs:EPSG::2101';

    /**
     * Lake / Maracaibo Grid M3
     * Extent: Venezuela - Maracaibo area, in lake
     * Grid coordinates are (500000 500000) at Maracaibo Cathedral (10°38'34.678"N, 71°36'20.224"W; Lake datum). Used
     * by Varco.
     */
    public const EPSG_LAKE_MARACAIBO_GRID_M3 = 'urn:ogc:def:crs:EPSG::2103';

    /**
     * Lake / Maracaibo La Rosa Grid
     * Extent: Venezuela - Maracaibo area offshore blocks I, II and III
     * Grid coordinates are (X=-17044 Y=29545) at Maracaibo Cathedral (10°38'34.678"N, 71°36'20.224"W; Lake datum).
     * Do not confuse with the La Rosa grid used in the Cabinas area (code 5810).
     */
    public const EPSG_LAKE_MARACAIBO_LA_ROSA_GRID = 'urn:ogc:def:crs:EPSG::2104';

    /**
     * La Canoa / UTM zone 18N
     * Extent: Venezuela - west of 72°W
     * Sometimes referred to as PSAD56 / UTM zone 18N.
     */
    public const EPSG_LA_CANOA_UTM_ZONE_18N = 'urn:ogc:def:crs:EPSG::24718';

    /**
     * La Canoa / UTM zone 19N
     * Extent: Venezuela - between 72°W and 66°W, onshore
     * Sometimes referred to as PSAD56 / UTM zone 19N.
     */
    public const EPSG_LA_CANOA_UTM_ZONE_19N = 'urn:ogc:def:crs:EPSG::24719';

    /**
     * La Canoa / UTM zone 20N
     * Extent: Venezuela - onshore east of 66°W
     * Sometimes referred to as PSAD56 / UTM zone 20N.
     */
    public const EPSG_LA_CANOA_UTM_ZONE_20N = 'urn:ogc:def:crs:EPSG::24720';

    /**
     * Leigon / Ghana Metre Grid
     * Extent: Ghana
     * Replaced Accra / Ghana National Grid (code 2136) in 1978.
     */
    public const EPSG_LEIGON_GHANA_METRE_GRID = 'urn:ogc:def:crs:EPSG::25000';

    /**
     * Le Pouce 1934 / Mauritius Grid
     * Extent: Mauritius - mainland onshore.
     */
    public const EPSG_LE_POUCE_1934_MAURITIUS_GRID = 'urn:ogc:def:crs:EPSG::3337';

    /**
     * LGD2006 / Libya TM
     * Extent: Libya.
     */
    public const EPSG_LGD2006_LIBYA_TM = 'urn:ogc:def:crs:EPSG::3177';

    /**
     * LGD2006 / Libya TM zone 10
     * Extent: Libya - onshore between 18°E and 20°E.
     */
    public const EPSG_LGD2006_LIBYA_TM_ZONE_10 = 'urn:ogc:def:crs:EPSG::3195';

    /**
     * LGD2006 / Libya TM zone 11
     * Extent: Libya - onshore between 20°E and 22°E.
     */
    public const EPSG_LGD2006_LIBYA_TM_ZONE_11 = 'urn:ogc:def:crs:EPSG::3196';

    /**
     * LGD2006 / Libya TM zone 12
     * Extent: Libya - onshore between 22°E and 24°E.
     */
    public const EPSG_LGD2006_LIBYA_TM_ZONE_12 = 'urn:ogc:def:crs:EPSG::3197';

    /**
     * LGD2006 / Libya TM zone 13
     * Extent: Libya - onshore east of 24°E.
     */
    public const EPSG_LGD2006_LIBYA_TM_ZONE_13 = 'urn:ogc:def:crs:EPSG::3198';

    /**
     * LGD2006 / Libya TM zone 5
     * Extent: Libya - west of 10°E.
     */
    public const EPSG_LGD2006_LIBYA_TM_ZONE_5 = 'urn:ogc:def:crs:EPSG::3190';

    /**
     * LGD2006 / Libya TM zone 6
     * Extent: Libya - onshore between 10°E and 12°E.
     */
    public const EPSG_LGD2006_LIBYA_TM_ZONE_6 = 'urn:ogc:def:crs:EPSG::3191';

    /**
     * LGD2006 / Libya TM zone 7
     * Extent: Libya - onshore between 12°E and 14°E.
     */
    public const EPSG_LGD2006_LIBYA_TM_ZONE_7 = 'urn:ogc:def:crs:EPSG::3192';

    /**
     * LGD2006 / Libya TM zone 8
     * Extent: Libya - onshore between 14°E and 16°E.
     */
    public const EPSG_LGD2006_LIBYA_TM_ZONE_8 = 'urn:ogc:def:crs:EPSG::3193';

    /**
     * LGD2006 / Libya TM zone 9
     * Extent: Libya - onshore between 16°E and 18°E.
     */
    public const EPSG_LGD2006_LIBYA_TM_ZONE_9 = 'urn:ogc:def:crs:EPSG::3194';

    /**
     * LGD2006 / UTM zone 32N
     * Extent: Libya - west of 12°E.
     */
    public const EPSG_LGD2006_UTM_ZONE_32N = 'urn:ogc:def:crs:EPSG::3199';

    /**
     * LGD2006 / UTM zone 33N
     * Extent: Libya - between 12°E and 18°E.
     */
    public const EPSG_LGD2006_UTM_ZONE_33N = 'urn:ogc:def:crs:EPSG::3201';

    /**
     * LGD2006 / UTM zone 34N
     * Extent: Libya - between 18°E and 24°E.
     */
    public const EPSG_LGD2006_UTM_ZONE_34N = 'urn:ogc:def:crs:EPSG::3202';

    /**
     * LGD2006 / UTM zone 35N
     * Extent: Libya - east of 24°E.
     */
    public const EPSG_LGD2006_UTM_ZONE_35N = 'urn:ogc:def:crs:EPSG::3203';

    /**
     * LibRef21 / UTM zone 28N
     * Extent: Liberia - offshore west of 12°W.
     */
    public const EPSG_LIBREF21_UTM_ZONE_28N = 'urn:ogc:def:crs:EPSG::10801';

    /**
     * LibRef21 / UTM zone 29N
     * Extent: Liberia - onshore, and offshore east of 12°W.
     */
    public const EPSG_LIBREF21_UTM_ZONE_29N = 'urn:ogc:def:crs:EPSG::10802';

    /**
     * Lisbon 1890 (Lisbon) / Portugal Bonne
     * Extent: Portugal - mainland - onshore
     * Replaced by definition using Greenwich meridian, CRS code 5017.
     */
    public const EPSG_LISBON_1890_LISBON_PORTUGAL_BONNE = 'urn:ogc:def:crs:EPSG::2963';

    /**
     * Lisbon 1890 / Portugal Bonne New
     * Extent: Portugal - mainland - onshore
     * Replaces original definition using Lisbon meridian, CRS code 2963.
     */
    public const EPSG_LISBON_1890_PORTUGAL_BONNE_NEW = 'urn:ogc:def:crs:EPSG::5017';

    /**
     * Lisbon (Lisbon) / Portuguese Grid
     * Extent: Portugal - mainland - onshore
     * Replaced by definition using Greenwich meridian, CRS code 5018.
     */
    public const EPSG_LISBON_LISBON_PORTUGUESE_GRID = 'urn:ogc:def:crs:EPSG::20791';

    /**
     * Lisbon (Lisbon) / Portuguese National Grid
     * Extent: Portugal - mainland - onshore.
     */
    public const EPSG_LISBON_LISBON_PORTUGUESE_NATIONAL_GRID = 'urn:ogc:def:crs:EPSG::20790';

    /**
     * Lisbon / Portuguese Grid New
     * Extent: Portugal - mainland - onshore
     * Replaces original definition using Lisbon meridian, CRS code 20791.
     */
    public const EPSG_LISBON_PORTUGUESE_GRID_NEW = 'urn:ogc:def:crs:EPSG::5018';

    /**
     * @deprecated use EPSG_ETRS89_LVA_LKS_92_LATVIA_TM instead
     */
    public const EPSG_LKS92_LATVIA_TM = 'urn:ogc:def:crs:EPSG::3059';

    /**
     * @deprecated use EPSG_ETRS89_LTU_LKS94_LITHUANIA_TM instead
     */
    public const EPSG_LKS94_LITHUANIA_TM = 'urn:ogc:def:crs:EPSG::3346';

    /**
     * @deprecated use EPSG_ETRS89_LVA_LKS_2020_LATVIA_TM instead
     */
    public const EPSG_LKS_2020_LATVIA_TM = 'urn:ogc:def:crs:EPSG::10306';

    /**
     * @deprecated use EPSG_ETRS89_LVA_LKS_92_LATVIA_TM instead
     */
    public const EPSG_LKS_92_LATVIA_TM = 'urn:ogc:def:crs:EPSG::3059';

    /**
     * Locodjo 1965 / TM 5 NW
     * Extent: Côte d'Ivoire (Ivory Coast) - offshore.
     */
    public const EPSG_LOCODJO_1965_TM_5_NW = 'urn:ogc:def:crs:EPSG::2164';

    /**
     * Locodjo 1965 / UTM zone 29N
     * Extent: Côte d'Ivoire (Ivory Coast) west of 6°W
     * Replaced by Abidjan 87 / UTM 29N (EPSG code 2043).
     */
    public const EPSG_LOCODJO_1965_UTM_ZONE_29N = 'urn:ogc:def:crs:EPSG::2042';

    /**
     * Locodjo 1965 / UTM zone 30N
     * Extent: Côte d'Ivoire (Ivory Coast) east of 6°W
     * Replaced by Abidjan 87 / UTM 30N (EPSG code 2041).
     */
    public const EPSG_LOCODJO_1965_UTM_ZONE_30N = 'urn:ogc:def:crs:EPSG::2040';

    /**
     * Lome / UTM zone 31N
     * Extent: Togo.
     */
    public const EPSG_LOME_UTM_ZONE_31N = 'urn:ogc:def:crs:EPSG::25231';

    /**
     * LTF2004(C)
     * Extent: France and Italy - on or related to the rail route from Lyon to Turin.
     */
    public const EPSG_LTF2004_C = 'urn:ogc:def:crs:EPSG::9549';

    /**
     * LUREF / Luxembourg TM
     * Extent: Luxembourg.
     */
    public const EPSG_LUREF_LUXEMBOURG_TM = 'urn:ogc:def:crs:EPSG::2169';

    /**
     * LUREF / Luxembourg TM (3D)
     * Extent: Luxembourg
     * The height error in assuming that the CS is Cartesian never exceeds 2mm per 100m height in Luxembourg. The
     * ellipsoidal height approximates NG95 height to 5-15cm. For engineering and other applications requiring physical
     * height use compound CRS code 9897.
     */
    public const EPSG_LUREF_LUXEMBOURG_TM_3D = 'urn:ogc:def:crs:EPSG::9895';

    /**
     * @deprecated use EPSG_LUREF_LUXEMBOURG_TM instead
     */
    public const EPSG_LUXEMBOURG_1930_GAUSS = 'urn:ogc:def:crs:EPSG::2169';

    /**
     * Luzon 1911 / Philippines zone I
     * Extent: Philippines - onshore west of 118°E
     * Replaced by PRS92 / Philippines zone 1 (CRS code 3121).
     */
    public const EPSG_LUZON_1911_PHILIPPINES_ZONE_I = 'urn:ogc:def:crs:EPSG::25391';

    /**
     * Luzon 1911 / Philippines zone II
     * Extent: Philippines - onshore approximately between 118°E and 120°E - Palawan; Calamian Islands
     * Replaced by PRS92 / Philippines zone 2 (CRS code 3122).
     */
    public const EPSG_LUZON_1911_PHILIPPINES_ZONE_II = 'urn:ogc:def:crs:EPSG::25392';

    /**
     * Luzon 1911 / Philippines zone III
     * Extent: Philippines - onshore approximately between 120°E and 122°E. Luzon (west of 122°E); Mindoro
     * Replaced by PRS92 / Philippines zone 3 (CRS code 3123).
     */
    public const EPSG_LUZON_1911_PHILIPPINES_ZONE_III = 'urn:ogc:def:crs:EPSG::25393';

    /**
     * Luzon 1911 / Philippines zone IV
     * Extent: Philippines - onshore approximately between 122°E and 124°E - southeast Luzon (east of 122°E);
     * Tablas; Masbate; Panay; Cebu; Negros; northwest Mindanao (west of 124°E)
     * Replaced by PRS92 / Philippines zone 4 (CRS code 3124).
     */
    public const EPSG_LUZON_1911_PHILIPPINES_ZONE_IV = 'urn:ogc:def:crs:EPSG::25394';

    /**
     * Luzon 1911 / Philippines zone V
     * Extent: Philippines - onshore approximately between 124°E and 126°E - east Mindanao (east of 124°E); Bohol;
     * Samar
     * Replaced by PRS92 / Philippines zone 5 (CRS code 3125).
     */
    public const EPSG_LUZON_1911_PHILIPPINES_ZONE_V = 'urn:ogc:def:crs:EPSG::25395';

    /**
     * Macao 1920 / Macao Grid
     * Extent: Macao.
     */
    public const EPSG_MACAO_1920_MACAO_GRID = 'urn:ogc:def:crs:EPSG::8433';

    /**
     * Macedonia State Coordinate System
     * Extent: North Macedonia
     * Truncated form of MGI 1901 / Balkans zones 7, CRS code 6316. Introduced in 2008, replacing MGI 1901 / Balkans
     * zones 7 and 8 (CRS codes 6316 and 8679) for use across whole country. Further truncated in CRS 9945 which with
     * CRS code 6316 used for cadastre.
     */
    public const EPSG_MACEDONIA_STATE_COORDINATE_SYSTEM = 'urn:ogc:def:crs:EPSG::6204';

    /**
     * Macedonia State Coordinate System truncated
     * Extent: North Macedonia
     * Macedonia State Coordinate System (CRS code 6204) with northing reduced by 4 million. Cadastral data from AREC
     * may be delivered in this CRS.
     */
    public const EPSG_MACEDONIA_STATE_COORDINATE_SYSTEM_TRUNCATED = 'urn:ogc:def:crs:EPSG::9945';

    /**
     * Madrid 1870 (Madrid) / Spain LCC
     * Extent: Spain - mainland onshore
     * Polyhedral projection used for large and medium scale topographic mapping and engineering survey. Replaced by
     * ED50 / UTM after 1970.
     */
    public const EPSG_MADRID_1870_MADRID_SPAIN_LCC = 'urn:ogc:def:crs:EPSG::2062';

    /**
     * MAGNA-SIRGAS 2018 / Colombia Bogota zone
     * Extent: Colombia - onshore between 1°30'W and 1°30'E of Bogota (approximately 75°35'W and 72°35'W of
     * Greenwich)
     * Replaces MAGNA-SIRGAS / Colombia Bogota zone (CRS code 3116). MAGNA-SIRGAS 2018 / Origen-Nacional should be used
     * for national topographic mapping.
     */
    public const EPSG_MAGNA_SIRGAS_2018_COLOMBIA_BOGOTA_ZONE = 'urn:ogc:def:crs:EPSG::11116';

    /**
     * MAGNA-SIRGAS 2018 / Colombia East Central zone
     * Extent: Colombia - onshore between 1°30'E and 4°30'E of Bogota (approximately 72°35'W and 69°35'W of
     * Greenwich)
     * Replaces MAGNA-SIRGAS / Colombia East Central zone (CRS code 3117).
     */
    public const EPSG_MAGNA_SIRGAS_2018_COLOMBIA_EAST_CENTRAL_ZONE = 'urn:ogc:def:crs:EPSG::11117';

    /**
     * MAGNA-SIRGAS 2018 / Colombia East zone
     * Extent: Colombia - east of 4°30'E of Bogota (approximately 69°35'W of Greenwich)
     * Replaces MAGNA-SIRGAS / Colombia East zone (CRS code 3118).
     */
    public const EPSG_MAGNA_SIRGAS_2018_COLOMBIA_EAST_ZONE = 'urn:ogc:def:crs:EPSG::11118';

    /**
     * MAGNA-SIRGAS 2018 / Colombia Far West zone
     * Extent: Colombia - mainland onshore west of 4°30'W of Bogota (approximately 78°35'W of Greenwich)
     * Replaces MAGNA-SIRGAS / Colombia Far West zone (CRS code 3114).
     */
    public const EPSG_MAGNA_SIRGAS_2018_COLOMBIA_FAR_WEST_ZONE = 'urn:ogc:def:crs:EPSG::11114';

    /**
     * MAGNA-SIRGAS 2018 / Colombia West zone
     * Extent: Colombia - onshore between 4°30'W and 1°30'W of Bogota (approximately 78°35'W and 75°35'W of
     * Greenwich)
     * Replaces MAGNA-SIRGAS / Colombia West zone (CRS code 3115).
     */
    public const EPSG_MAGNA_SIRGAS_2018_COLOMBIA_WEST_ZONE = 'urn:ogc:def:crs:EPSG::11115';

    /**
     * MAGNA-SIRGAS 2018 / Origen-Nacional
     * Extent: Colombia. Includes San Andres y Providencia, Malpelo Islands, Roncador Bank, Serrana Bank and Serranilla
     * Bank
     * Used for the Multipurpose Cadastre and to support GIS-based land administration. Originally described using
     * "MAGNA-SIRGAS" as base CRS, but redefined by IGAC using "MAGNA-SIRGAS 2018". 0.3m difference not significant for
     * quoted usage.
     */
    public const EPSG_MAGNA_SIRGAS_2018_ORIGEN_NACIONAL = 'urn:ogc:def:crs:EPSG::9377';

    /**
     * MAGNA-SIRGAS / Arauca urban grid
     * Extent: Colombia - Arauca city.
     */
    public const EPSG_MAGNA_SIRGAS_ARAUCA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6244';

    /**
     * MAGNA-SIRGAS / Armenia urban grid
     * Extent: Colombia - Armenia city.
     */
    public const EPSG_MAGNA_SIRGAS_ARMENIA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6245';

    /**
     * MAGNA-SIRGAS / Barranquilla urban grid
     * Extent: Colombia - Barranquilla city.
     */
    public const EPSG_MAGNA_SIRGAS_BARRANQUILLA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6246';

    /**
     * MAGNA-SIRGAS / Bogota urban grid
     * Extent: Colombia - Bogota DC city.
     */
    public const EPSG_MAGNA_SIRGAS_BOGOTA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6247';

    /**
     * MAGNA-SIRGAS / Bucaramanga urban grid
     * Extent: Colombia - Bucaramanga city.
     */
    public const EPSG_MAGNA_SIRGAS_BUCARAMANGA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6248';

    /**
     * MAGNA-SIRGAS / Cali urban grid
     * Extent: Colombia - Cali city.
     */
    public const EPSG_MAGNA_SIRGAS_CALI_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6249';

    /**
     * MAGNA-SIRGAS / Cartagena urban grid
     * Extent: Colombia - Cartagena city.
     */
    public const EPSG_MAGNA_SIRGAS_CARTAGENA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6250';

    /**
     * MAGNA-SIRGAS / Colombia Bogota zone
     * Extent: Colombia - onshore between 1°30'W and 1°30'E of Bogota (approximately 75°35'W and 72°35'W of
     * Greenwich)
     * Replaces Bogota 1975 / Colombia Bogota zone (CRS code 21897). Replaced by MAGNA-SIRGAS 2018 / Colombia Bogota
     * zone (CRS code 11116). MAGNA-SIRGAS 2018 / Origen-Nacional should be used for national topographic mapping.
     */
    public const EPSG_MAGNA_SIRGAS_COLOMBIA_BOGOTA_ZONE = 'urn:ogc:def:crs:EPSG::3116';

    /**
     * MAGNA-SIRGAS / Colombia East Central zone
     * Extent: Colombia - onshore between 1°30'E and 4°30'E of Bogota (approximately 72°35'W and 69°35'W of
     * Greenwich)
     * Replaces Bogota 1975 / Colombia East Central zone (CRS code 21898). Replaced by MAGNA-SIRGAS 2018 / Colombia
     * East Central zone (CRS code 11117).
     */
    public const EPSG_MAGNA_SIRGAS_COLOMBIA_EAST_CENTRAL_ZONE = 'urn:ogc:def:crs:EPSG::3117';

    /**
     * MAGNA-SIRGAS / Colombia East zone
     * Extent: Colombia - east of 4°30'E of Bogota (approximately 69°35'W of Greenwich)
     * Replaces Bogota 1975 / Colombia East zone (CRS code 21899). Replaced by MAGNA-SIRGAS 2018 / Colombia East zone
     * (CRS code 11118).
     */
    public const EPSG_MAGNA_SIRGAS_COLOMBIA_EAST_ZONE = 'urn:ogc:def:crs:EPSG::3118';

    /**
     * MAGNA-SIRGAS / Colombia Far West zone
     * Extent: Colombia - mainland onshore west of 4°30'W of Bogota (approximately 78°35'W of Greenwich)
     * Partially replaces Bogota 1975 / Colombia West zone (CRS code 21896). Replaced by MAGNA-SIRGAS 2018 / Colombia
     * Far West zone (CRS code 11114).
     */
    public const EPSG_MAGNA_SIRGAS_COLOMBIA_FAR_WEST_ZONE = 'urn:ogc:def:crs:EPSG::3114';

    /**
     * MAGNA-SIRGAS / Colombia West zone
     * Extent: Colombia - onshore between 4°30'W and 1°30'W of Bogota (approximately 78°35'W and 75°35'W of
     * Greenwich)
     * Partially replaces Bogota 1975 / Colombia West zone (CRS code 21896). Replaced by MAGNA-SIRGAS 2018 / Colombia
     * West zone (CRS code 11115).
     */
    public const EPSG_MAGNA_SIRGAS_COLOMBIA_WEST_ZONE = 'urn:ogc:def:crs:EPSG::3115';

    /**
     * MAGNA-SIRGAS / Cucuta urban grid
     * Extent: Colombia - Cucuta city.
     */
    public const EPSG_MAGNA_SIRGAS_CUCUTA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6251';

    /**
     * MAGNA-SIRGAS / Florencia urban grid
     * Extent: Colombia - Florencia city.
     */
    public const EPSG_MAGNA_SIRGAS_FLORENCIA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6252';

    /**
     * MAGNA-SIRGAS / Ibague urban grid
     * Extent: Colombia - Ibague city.
     */
    public const EPSG_MAGNA_SIRGAS_IBAGUE_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6253';

    /**
     * MAGNA-SIRGAS / Inirida urban grid
     * Extent: Colombia - Inirida city.
     */
    public const EPSG_MAGNA_SIRGAS_INIRIDA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6254';

    /**
     * MAGNA-SIRGAS / Leticia urban grid
     * Extent: Colombia - Leticia city.
     */
    public const EPSG_MAGNA_SIRGAS_LETICIA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6255';

    /**
     * MAGNA-SIRGAS / Manizales urban grid
     * Extent: Colombia - Manizales city.
     */
    public const EPSG_MAGNA_SIRGAS_MANIZALES_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6256';

    /**
     * MAGNA-SIRGAS / Medellin urban grid
     * Extent: Colombia - Medellin city.
     */
    public const EPSG_MAGNA_SIRGAS_MEDELLIN_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6257';

    /**
     * MAGNA-SIRGAS / Mitu urban grid
     * Extent: Colombia - Mitu city.
     */
    public const EPSG_MAGNA_SIRGAS_MITU_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6258';

    /**
     * MAGNA-SIRGAS / Mocoa urban grid
     * Extent: Colombia - Mocoa city.
     */
    public const EPSG_MAGNA_SIRGAS_MOCOA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6259';

    /**
     * MAGNA-SIRGAS / Monteria urban grid
     * Extent: Colombia - Monteria city.
     */
    public const EPSG_MAGNA_SIRGAS_MONTERIA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6260';

    /**
     * MAGNA-SIRGAS / Neiva urban grid
     * Extent: Colombia - Neiva city.
     */
    public const EPSG_MAGNA_SIRGAS_NEIVA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6261';

    /**
     * MAGNA-SIRGAS / Pasto urban grid
     * Extent: Colombia - Pasto city.
     */
    public const EPSG_MAGNA_SIRGAS_PASTO_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6262';

    /**
     * MAGNA-SIRGAS / Pereira urban grid
     * Extent: Colombia - Pereira city.
     */
    public const EPSG_MAGNA_SIRGAS_PEREIRA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6263';

    /**
     * MAGNA-SIRGAS / Popayan urban grid
     * Extent: Colombia - Popayan city.
     */
    public const EPSG_MAGNA_SIRGAS_POPAYAN_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6264';

    /**
     * MAGNA-SIRGAS / Puerto Carreno urban grid
     * Extent: Colombia - Puerto Carreno city.
     */
    public const EPSG_MAGNA_SIRGAS_PUERTO_CARRENO_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6265';

    /**
     * MAGNA-SIRGAS / Quibdo urban grid
     * Extent: Colombia - Quibdo city.
     */
    public const EPSG_MAGNA_SIRGAS_QUIBDO_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6266';

    /**
     * MAGNA-SIRGAS / Riohacha urban grid
     * Extent: Colombia - Riohacha city.
     */
    public const EPSG_MAGNA_SIRGAS_RIOHACHA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6267';

    /**
     * MAGNA-SIRGAS / Santa Marta urban grid
     * Extent: Colombia - Santa Marta city.
     */
    public const EPSG_MAGNA_SIRGAS_SANTA_MARTA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6270';

    /**
     * MAGNA-SIRGAS / San Andres urban grid
     * Extent: Colombia - San Andres city.
     */
    public const EPSG_MAGNA_SIRGAS_SAN_ANDRES_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6268';

    /**
     * MAGNA-SIRGAS / San Jose del Guaviare urban grid
     * Extent: Colombia - San Jose del Guaviare city.
     */
    public const EPSG_MAGNA_SIRGAS_SAN_JOSE_DEL_GUAVIARE_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6269';

    /**
     * MAGNA-SIRGAS / Sucre urban grid
     * Extent: Colombia - Sucre city.
     */
    public const EPSG_MAGNA_SIRGAS_SUCRE_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6271';

    /**
     * MAGNA-SIRGAS / Tunja urban grid
     * Extent: Colombia - Tunja city.
     */
    public const EPSG_MAGNA_SIRGAS_TUNJA_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6272';

    /**
     * MAGNA-SIRGAS / Valledupar urban grid
     * Extent: Colombia - Valledupar city.
     */
    public const EPSG_MAGNA_SIRGAS_VALLEDUPAR_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6273';

    /**
     * MAGNA-SIRGAS / Villavicencio urban grid
     * Extent: Colombia - Villavicencio city.
     */
    public const EPSG_MAGNA_SIRGAS_VILLAVICENCIO_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6274';

    /**
     * MAGNA-SIRGAS / Yopal urban grid
     * Extent: Colombia - Yopal city.
     */
    public const EPSG_MAGNA_SIRGAS_YOPAL_URBAN_GRID = 'urn:ogc:def:crs:EPSG::6275';

    /**
     * Makassar (Jakarta) / NEIEZ
     * Extent: Indonesia - south west Sulawesi
     * Replaced by Greenwich-based Makassar / NEIEZ (CRS code 3002).
     */
    public const EPSG_MAKASSAR_JAKARTA_NEIEZ = 'urn:ogc:def:crs:EPSG::5331';

    /**
     * Makassar / NEIEZ
     * Extent: Indonesia - south west Sulawesi.
     */
    public const EPSG_MAKASSAR_NEIEZ = 'urn:ogc:def:crs:EPSG::3002';

    /**
     * Malongo 1987 / UTM zone 32S
     * Extent: Angola (Cabinda) - offshore; The Democratic Republic of the Congo (Zaire) - offshore
     * Replaced Mhast (offshore) / UTM zone 32S (CRS code 3354) in 1987. References to "Mhast" since 1987 often should
     * have stated "Malongo 1987".
     */
    public const EPSG_MALONGO_1987_UTM_ZONE_32S = 'urn:ogc:def:crs:EPSG::25932';

    /**
     * Malongo 1987 / UTM zone 33S
     * Extent: The Democratic Republic of the Congo (Zaire) - offshore.
     */
    public const EPSG_MALONGO_1987_UTM_ZONE_33S = 'urn:ogc:def:crs:EPSG::7992';

    /**
     * MALS09 Grid
     * Extent: UK - on or related to the rail route from London (Marylebone) to Leamington Spa
     * Defined through transformation ETRS89-GBR [OSNet v2009] to MALS09-IRF (1) (code 10225) and map projection
     * MALS09-TM (code 10226). Emulates the MALS09 Snake projection applied to ETRS89 as realized through OSNet v2009.
     */
    public const EPSG_MALS09_GRID = 'urn:ogc:def:crs:EPSG::10227';

    /**
     * Manoca 1962 / UTM zone 32N
     * Extent: Cameroon - coastal area
     * Replaces Douala 1948 / AOF west (code 2214). The intent of the Bukavu 1953 conference was to adopt the Clarke
     * 1880 (RGN) ellipsoid (code 7012) but in practice this CRS has used the IGN version.
     */
    public const EPSG_MANOCA_1962_UTM_ZONE_32N = 'urn:ogc:def:crs:EPSG::2215';

    /**
     * MARGEN / UTM zone 19S
     * Extent: Bolivia - west of 66°W
     * Replaces PSAD56 / UTM zone 19S (CRS code 24879) in Bolivia.
     */
    public const EPSG_MARGEN_UTM_ZONE_19S = 'urn:ogc:def:crs:EPSG::5356';

    /**
     * MARGEN / UTM zone 20S
     * Extent: Bolivia between 66°W and 60°W
     * Replaces PSAD56 / UTM zone 20S (CRS code 24880) in Bolivia.
     */
    public const EPSG_MARGEN_UTM_ZONE_20S = 'urn:ogc:def:crs:EPSG::5355';

    /**
     * MARGEN / UTM zone 21S
     * Extent: Bolivia - east of 60°W
     * Replaces PSAD56 / UTM zone 21S (CRS code 24881) in Bolivia.
     */
    public const EPSG_MARGEN_UTM_ZONE_21S = 'urn:ogc:def:crs:EPSG::5357';

    /**
     * Martinique 1938 / UTM zone 20N
     * Extent: Martinique - onshore
     * Replaced by RRAF 1991 / UTM zone 20N (CRS code 4559).
     */
    public const EPSG_MARTINIQUE_1938_UTM_ZONE_20N = 'urn:ogc:def:crs:EPSG::2973';

    /**
     * Massawa / UTM zone 37N
     * Extent: Eritrea.
     */
    public const EPSG_MASSAWA_UTM_ZONE_37N = 'urn:ogc:def:crs:EPSG::26237';

    /**
     * MATRF2022e2020 / Guam and Northern Mariana Islands
     * Extent: Guam - onshore. Northern Mariana Islands - onshore
     * See code 24308 for equivalent CRS in (international) feet.
     */
    public const EPSG_MATRF2022E2020_GUAM_AND_NORTHERN_MARIANA_ISLANDS = 'urn:ogc:def:crs:EPSG::24307';

    /**
     * MATRF2022e2020 / Guam and Northern Mariana Islands (ft)
     * Extent: Guam - onshore. Northern Mariana Islands - onshore
     * See code 24307 for equivalent CRS in meters.
     */
    public const EPSG_MATRF2022E2020_GUAM_AND_NORTHERN_MARIANA_ISLANDS_FT = 'urn:ogc:def:crs:EPSG::24308';

    /**
     * Maupiti 83 / UTM zone 5S
     * Extent: French Polynesia - Society Islands - Maupiti
     * Replaced by RGPF / UTM zone 5S, CRS code 3296.
     */
    public const EPSG_MAUPITI_83_UTM_ZONE_5S = 'urn:ogc:def:crs:EPSG::3306';

    /**
     * Mauritania 1999 / UTM zone 28N
     * Extent: Mauritania - 18°W to 12°W.
     */
    public const EPSG_MAURITANIA_1999_UTM_ZONE_28N = 'urn:ogc:def:crs:EPSG::3343';

    /**
     * Mauritania 1999 / UTM zone 29N
     * Extent: Mauritania - between 12°W and 6°W.
     */
    public const EPSG_MAURITANIA_1999_UTM_ZONE_29N = 'urn:ogc:def:crs:EPSG::3344';

    /**
     * Mauritania 1999 / UTM zone 30N
     * Extent: Mauritania - east of 6°W.
     */
    public const EPSG_MAURITANIA_1999_UTM_ZONE_30N = 'urn:ogc:def:crs:EPSG::3345';

    /**
     * Merchich / Nord Maroc
     * Extent: Morocco onshore north of 35 grads North (31°30'N).
     */
    public const EPSG_MERCHICH_NORD_MAROC = 'urn:ogc:def:crs:EPSG::26191';

    /**
     * Merchich / Sahara Nord
     * Extent: Western Sahara - onshore north of 27grads North (24°18'N).
     */
    public const EPSG_MERCHICH_SAHARA_NORD = 'urn:ogc:def:crs:EPSG::26194';

    /**
     * Merchich / Sahara Sud
     * Extent: Western Sahara - onshore south of 27grads North (24°18'N).
     */
    public const EPSG_MERCHICH_SAHARA_SUD = 'urn:ogc:def:crs:EPSG::26195';

    /**
     * Merchich / Sud Maroc
     * Extent: Morocco onshore south of 35 grads North (31°30'N).
     */
    public const EPSG_MERCHICH_SUD_MAROC = 'urn:ogc:def:crs:EPSG::26192';

    /**
     * Mexico ITRF2008 / LCC
     * Extent: Mexico
     * Replaces Mexico ITRF92 / LCC (CRS code 6362) from December 2010.
     */
    public const EPSG_MEXICO_ITRF2008_LCC = 'urn:ogc:def:crs:EPSG::6372';

    /**
     * Mexico ITRF2008 / UTM zone 11N
     * Extent: Mexico west of 114°W
     * Replaces Mexico ITRF92 / UTM zone 11N (CRS code 4484) from December 2010.
     */
    public const EPSG_MEXICO_ITRF2008_UTM_ZONE_11N = 'urn:ogc:def:crs:EPSG::6366';

    /**
     * Mexico ITRF2008 / UTM zone 12N
     * Extent: Mexico between 114°W and 108°W
     * Replaces Mexico ITRF92 / UTM zone 12N (CRS code 4485) from December 2010.
     */
    public const EPSG_MEXICO_ITRF2008_UTM_ZONE_12N = 'urn:ogc:def:crs:EPSG::6367';

    /**
     * Mexico ITRF2008 / UTM zone 13N
     * Extent: Mexico between 108°W and 102°W
     * Replaces Mexico ITRF92 / UTM zone 13N (CRS code 4486) from December 2010.
     */
    public const EPSG_MEXICO_ITRF2008_UTM_ZONE_13N = 'urn:ogc:def:crs:EPSG::6368';

    /**
     * Mexico ITRF2008 / UTM zone 14N
     * Extent: Mexico between 102°W and 96°W
     * Replaces Mexico ITRF92 / UTM zone 14N (CRS code 4487) from December 2010.
     */
    public const EPSG_MEXICO_ITRF2008_UTM_ZONE_14N = 'urn:ogc:def:crs:EPSG::6369';

    /**
     * Mexico ITRF2008 / UTM zone 15N
     * Extent: Mexico between 96°W and 90°W
     * Replaces Mexico ITRF92 / UTM zone 15N (CRS code 4488) from December 2010.
     */
    public const EPSG_MEXICO_ITRF2008_UTM_ZONE_15N = 'urn:ogc:def:crs:EPSG::6370';

    /**
     * Mexico ITRF2008 / UTM zone 16N
     * Extent: Mexico east of 90°W
     * Replaces Mexico ITRF92 / UTM zone 16N (CRS code 4489) from December 2010.
     */
    public const EPSG_MEXICO_ITRF2008_UTM_ZONE_16N = 'urn:ogc:def:crs:EPSG::6371';

    /**
     * Mexico ITRF92 / LCC
     * Extent: Mexico
     * Replaced by Mexico ITRF2008 / LCC (CRS code 6372) from December 2010.
     */
    public const EPSG_MEXICO_ITRF92_LCC = 'urn:ogc:def:crs:EPSG::6362';

    /**
     * Mexico ITRF92 / UTM zone 11N
     * Extent: Mexico west of 114°W
     * Replaces NAD27 / UTM zone 11N (CRS code 26711). Replaced by Mexico ITRF2008 / UTM zone 11N (CRS code 6366) from
     * December 2010.
     */
    public const EPSG_MEXICO_ITRF92_UTM_ZONE_11N = 'urn:ogc:def:crs:EPSG::4484';

    /**
     * Mexico ITRF92 / UTM zone 12N
     * Extent: Mexico between 114°W and 108°W
     * Replaces NAD27 / UTM zone 12N (CRS code 26712). Replaced by Mexico ITRF2008 / UTM zone 12N (CRS code 6367) from
     * December 2010.
     */
    public const EPSG_MEXICO_ITRF92_UTM_ZONE_12N = 'urn:ogc:def:crs:EPSG::4485';

    /**
     * Mexico ITRF92 / UTM zone 13N
     * Extent: Mexico between 108°W and 102°W
     * Replaces NAD27 / UTM zone 13N (CRS code 26713). Replaced by Mexico ITRF2008 / UTM zone 13N (CRS code 6368) from
     * December 2010.
     */
    public const EPSG_MEXICO_ITRF92_UTM_ZONE_13N = 'urn:ogc:def:crs:EPSG::4486';

    /**
     * Mexico ITRF92 / UTM zone 14N
     * Extent: Mexico between 102°W and 96°W
     * Replaces NAD27 / UTM zone 14N (CRS code 26714). Replaced by Mexico ITRF2008 / UTM zone 14N (CRS code 6369) from
     * December 2010.
     */
    public const EPSG_MEXICO_ITRF92_UTM_ZONE_14N = 'urn:ogc:def:crs:EPSG::4487';

    /**
     * Mexico ITRF92 / UTM zone 15N
     * Extent: Mexico between 96°W and 90°W
     * Replaces NAD27 / UTM zone 15N (CRS code 26715). Replaced by Mexico ITRF2008 / UTM zone 15N (CRS code 6370) from
     * December 2010.
     */
    public const EPSG_MEXICO_ITRF92_UTM_ZONE_15N = 'urn:ogc:def:crs:EPSG::4488';

    /**
     * Mexico ITRF92 / UTM zone 16N
     * Extent: Mexico east of 90°W
     * Replaces NAD27 / UTM zone 16N (CRS code 26716). Replaced by Mexico ITRF2008 / UTM zone 16N (CRS code 6371) from
     * December 2010.
     */
    public const EPSG_MEXICO_ITRF92_UTM_ZONE_16N = 'urn:ogc:def:crs:EPSG::4489';

    /**
     * MGI 1901 / Balkans zone 5
     * Extent: Bosnia and Herzegovina - west of 16°30'E; Croatia - onshore west of 16°30'E; Slovenia - onshore
     * Introduced in 1924. In Slovenia replaced by D48 / GK (CRS code 3912). In Croatia replaced by HTRS96 / Croatia TM
     * (CRS code 3765). In Bosnia and Herzegovina replaced by BH_ETRS89 / TM (CRS code 10329).
     */
    public const EPSG_MGI_1901_BALKANS_ZONE_5 = 'urn:ogc:def:crs:EPSG::8677';

    /**
     * MGI 1901 / Balkans zone 6
     * Extent: Bosnia and Herzegovina - between 16°30'E and 19°30'E; Croatia - onshore east of 16°30'E; Montenegro -
     * onshore west of 19°30'E; Serbia - west of 19°30'E
     * Introduced in 1924. In Croatia replaced by HTRS96 / Croatia TM (CRS code 3765). In Bosnia and Herzegovina
     * replaced by BH_ETRS89 / TM (CRS code 10329).
     */
    public const EPSG_MGI_1901_BALKANS_ZONE_6 = 'urn:ogc:def:crs:EPSG::8678';

    /**
     * MGI 1901 / Balkans zone 7
     * Extent: Bosnia and Herzegovina - east of 19°30'E; Kosovo; Montenegro - east of 19°30'E; Serbia - between
     * 19°30'E and 22°30'E, North Macedonia
     * Introduced in 1924. In Macedonia replaced by MSCS (CRS code 6204) from 2008 but from 2013 this CRS used for AREC
     * electronic cadastral database (E-kat) across whole country. In Bosnia and Herzegovina replaced by BH_ETRS89 / TM
     * (CRS code 10329).
     */
    public const EPSG_MGI_1901_BALKANS_ZONE_7 = 'urn:ogc:def:crs:EPSG::6316';

    /**
     * MGI 1901 / Balkans zone 8
     * Extent: North Macedonia - east of 22°30'E; Serbia - east of 22°30'E
     * Introduced in 1924. In Macedonia replaced by MSCS (CRS codes 6204 and 6316) from 2008.
     */
    public const EPSG_MGI_1901_BALKANS_ZONE_8 = 'urn:ogc:def:crs:EPSG::8679';

    /**
     * MGI 1901 / Slovene National Grid
     * Extent: Slovenia
     * In Slovenia replaces MGI 1901 / Balkans zone 5 (D48 zone 5) (CRS code 8677) and MGI 1901 / Slovenia Grid (CRS
     * code 8686). Replaced by D96/TM (CRS code 3794) although old cadastral records still related to D48/GK.
     */
    public const EPSG_MGI_1901_SLOVENE_NATIONAL_GRID = 'urn:ogc:def:crs:EPSG::3912';

    /**
     * MGI 1901 / Slovenia Grid
     * Extent: Slovenia
     * Truncated form of MGI 1901 / Balkans zone 5 (CRS code 8677). Replaced by D48/GK (CRS code 3912) soon after
     * Slovenian independence.
     */
    public const EPSG_MGI_1901_SLOVENIA_GRID = 'urn:ogc:def:crs:EPSG::8686';

    /**
     * MGI / Austria Central
     * Extent: Austria between 11°50'E and 14°50'E of Greenwich (29°30'E and 32°30'E of Ferro)
     * Greenwich equivalent of MGI (Ferro) / Austria Central Zone (alias Gebrauchsnetz) (EPSG code 31282).
     */
    public const EPSG_MGI_AUSTRIA_CENTRAL = 'urn:ogc:def:crs:EPSG::9272';

    /**
     * MGI / Austria East
     * Extent: Austria east of 14°50'E of Greenwich (32°30'E of Ferro)
     * Greenwich equivalent of MGI (Ferro) / Austria East Zone (alias Gebrauchsnetz) (EPSG code 31283).
     */
    public const EPSG_MGI_AUSTRIA_EAST = 'urn:ogc:def:crs:EPSG::9273';

    /**
     * MGI / Austria GK Central
     * Extent: Austria between 11°50'E and 14°50'E of Greenwich (29°30'E and 32°30'E of Ferro)
     * Used as default CRS for digital data distribution through the BEV Geoportal. See CRS code 31252 for equivalent
     * CRS referenced to Ferro meridian.
     */
    public const EPSG_MGI_AUSTRIA_GK_CENTRAL = 'urn:ogc:def:crs:EPSG::31255';

    /**
     * MGI / Austria GK East
     * Extent: Austria east of 14°50'E of Greenwich (32°30'E of Ferro)
     * Used as default CRS for digital data distribution through the BEV Geoportal. See CRS code 31253 for equivalent
     * CRS referenced to Ferro meridian.
     */
    public const EPSG_MGI_AUSTRIA_GK_EAST = 'urn:ogc:def:crs:EPSG::31256';

    /**
     * MGI / Austria GK M28
     * Extent: Austria west of 11°50'E of Greenwich (29°30'E of Ferro)
     * MGI / Austria M28 (CRS code 31284) with reduced northing.
     */
    public const EPSG_MGI_AUSTRIA_GK_M28 = 'urn:ogc:def:crs:EPSG::31257';

    /**
     * MGI / Austria GK M31
     * Extent: Austria between 11°50'E and 14°50'E of Greenwich (29°30'E and 32°30'E of Ferro)
     * MGI / Austria M31 (CRS code 31285) with reduced northing.
     */
    public const EPSG_MGI_AUSTRIA_GK_M31 = 'urn:ogc:def:crs:EPSG::31258';

    /**
     * MGI / Austria GK M34
     * Extent: Austria east of 14°50'E of Greenwich (32°30'E of Ferro)
     * MGI / Austria M34 (CRS code 31286) with reduced northing.
     */
    public const EPSG_MGI_AUSTRIA_GK_M34 = 'urn:ogc:def:crs:EPSG::31259';

    /**
     * MGI / Austria GK West
     * Extent: Austria west of 11°50'E of Greenwich (29°30'E of Ferro)
     * Used as default CRS for digital data distribution through the BEV Geoportal. See CRS code 31251 for equivalent
     * CRS referenced to Ferro meridian.
     */
    public const EPSG_MGI_AUSTRIA_GK_WEST = 'urn:ogc:def:crs:EPSG::31254';

    /**
     * MGI / Austria Lambert
     * Extent: Austria
     * Replaced by ETRS89 / Austria Lambert (CRS code 3416).
     */
    public const EPSG_MGI_AUSTRIA_LAMBERT = 'urn:ogc:def:crs:EPSG::31287';

    /**
     * MGI / Austria M28
     * Extent: Austria west of 11°50'E of Greenwich (29°30'E of Ferro)
     * Greenwich equivalent of MGI (Ferro) / M28 (alias Bundesmeldenetz M28) (EPSG code 31288).
     */
    public const EPSG_MGI_AUSTRIA_M28 = 'urn:ogc:def:crs:EPSG::31284';

    /**
     * MGI / Austria M31
     * Extent: Austria between 11°50'E and 14°50'E of Greenwich (29°30'E and 32°30'E of Ferro)
     * Greenwich equivalent of MGI (Ferro) / M31 (alias Bundesmeldenetz M31) (EPSG code 31289).
     */
    public const EPSG_MGI_AUSTRIA_M31 = 'urn:ogc:def:crs:EPSG::31285';

    /**
     * MGI / Austria M34
     * Extent: Austria east of 14°50'E of Greenwich (32°30'E of Ferro)
     * Greenwich equivalent of MGI (Ferro) / M34 (alias Bundesmeldenetz M34) (EPSG code 31290).
     */
    public const EPSG_MGI_AUSTRIA_M34 = 'urn:ogc:def:crs:EPSG::31286';

    /**
     * MGI / Austria West
     * Extent: Austria west of 11°50'E of Greenwich (29°30'E of Ferro)
     * Greenwich equivalent of MGI (Ferro) / Austria West Zone (alias Gebrauchsnetz) (EPSG code 31281).
     */
    public const EPSG_MGI_AUSTRIA_WEST = 'urn:ogc:def:crs:EPSG::9271';

    /**
     * MGI (Ferro) / Austria Central Zone
     * Extent: Austria between 11°50'E and 14°50'E of Greenwich (29°30'E and 32°30'E of Ferro)
     * Also known as "Gebrauchsnetz M31". See MGI / Austria Central (CRS code 9272) for equivalent Greenwich-based
     * system used for BEV Geoportal. For other uses see MGI (Ferro) / M31 (alias Bundesmeldenetz M31) (CRS code
     * 31289).
     */
    public const EPSG_MGI_FERRO_AUSTRIA_CENTRAL_ZONE = 'urn:ogc:def:crs:EPSG::31282';

    /**
     * MGI (Ferro) / Austria East Zone
     * Extent: Austria east of 14°50'E of Greenwich (32°30'E of Ferro)
     * Also known as "Gebrauchsnetz M34". See MGI / Austria East (CRS code 9273) for equivalent Greenwich-based system
     * used for BEV Geoportal. For other uses see MGI (Ferro) / M34 (alias Bundesmeldenetz M34) (CRS code 31290).
     */
    public const EPSG_MGI_FERRO_AUSTRIA_EAST_ZONE = 'urn:ogc:def:crs:EPSG::31283';

    /**
     * MGI (Ferro) / Austria GK Central Zone
     * Extent: Austria between 11°50'E and 14°50'E of Greenwich (29°30'E and 32°30'E of Ferro)
     * MGI (Ferro) / Austria Central Zone (CRS code 31282) with reduced northing. See CRS code 31255 for equivalent
     * referenced to Greenwich meridian.
     */
    public const EPSG_MGI_FERRO_AUSTRIA_GK_CENTRAL_ZONE = 'urn:ogc:def:crs:EPSG::31252';

    /**
     * MGI (Ferro) / Austria GK East Zone
     * Extent: Austria east of 14°50'E of Greenwich (32°30'E of Ferro)
     * MGI (Ferro) / Austria East Zone (CRS code 31283) with reduced northing. See CRS code 31256 for equivalent
     * referenced to Greenwich meridian.
     */
    public const EPSG_MGI_FERRO_AUSTRIA_GK_EAST_ZONE = 'urn:ogc:def:crs:EPSG::31253';

    /**
     * MGI (Ferro) / Austria GK West Zone
     * Extent: Austria west of 11°50'E of Greenwich (29°30'E of Ferro)
     * MGI (Ferro) / Austria West Zone (CRS code 31281) with reduced northing. See CRS code 31254 for equivalent
     * referenced to Greenwich meridian.
     */
    public const EPSG_MGI_FERRO_AUSTRIA_GK_WEST_ZONE = 'urn:ogc:def:crs:EPSG::31251';

    /**
     * MGI (Ferro) / Austria West Zone
     * Extent: Austria west of 11°50'E of Greenwich (29°30'E of Ferro)
     * Also known as "Gebrauchsnetz M28". See MGI / Austria West (CRS code 9271) for equivalent Greenwich-based system
     * used for BEV Geoportal. For other uses see MGI (Ferro) / Austria zone M28 (alias Bundesmeldenetz M28) (CRS code
     * 31288).
     */
    public const EPSG_MGI_FERRO_AUSTRIA_WEST_ZONE = 'urn:ogc:def:crs:EPSG::31281';

    /**
     * MGI (Ferro) / Austria zone M28
     * Extent: Austria west of 11°50'E of Greenwich (29°30'E of Ferro)
     * Also known as Bundesmeldenetz. For equivalent using Greenwich meridian see MGI / Austria M28 (code 31284). For
     * cadastral survey see MGI (Ferro) / Austria West Zone (alias Gebrauchsnetz M28) (EPSG code 31281).
     */
    public const EPSG_MGI_FERRO_AUSTRIA_ZONE_M28 = 'urn:ogc:def:crs:EPSG::31288';

    /**
     * MGI (Ferro) / Austria zone M31
     * Extent: Austria between 11°50'E and 14°50'E of Greenwich (29°30'E and 32°30'E of Ferro)
     * Also known as Bundesmeldenetz. For equivalent using Greenwich meridian see MGI / Austria M31 (code 31285). For
     * cadastral survey see MGI (Ferro) / Austria Central Zone (alias Gebrauchsnetz M31) (EPSG code 31282).
     */
    public const EPSG_MGI_FERRO_AUSTRIA_ZONE_M31 = 'urn:ogc:def:crs:EPSG::31289';

    /**
     * MGI (Ferro) / Austria zone M34
     * Extent: Austria east of 14°50'E of Greenwich (32°30'E of Ferro)
     * Also known as Bundesmeldenetz. For equivalent using Greenwich meridian see MGI / Austria M34 (code 31286). For
     * cadastral survey see MGI (Ferro) / Austria East Zone (alias Gebrauchsnetz M34) (EPSG code 31283).
     */
    public const EPSG_MGI_FERRO_AUSTRIA_ZONE_M34 = 'urn:ogc:def:crs:EPSG::31290';

    /**
     * Mhast (offshore) / UTM zone 32S
     * Extent: Angola (Cabinda) - offshore; The Democratic Republic of the Congo (Zaire) - offshore
     * Used by CABGOC for offshore areas between 1979 and 1987. Differs from Mhast (onshore) / UTM zone 32S by
     * approximately 10m. Replaced by Malongo 1987 / UTM zone 32S (CRS code 25932) in 1987.
     */
    public const EPSG_MHAST_OFFSHORE_UTM_ZONE_32S = 'urn:ogc:def:crs:EPSG::3354';

    /**
     * Mhast (onshore) / UTM zone 32S
     * Extent: Angola (Cabinda); The Democratic Republic of the Congo (Zaire) - onshore coastal area and offshore
     * Used by CABGOC. For offshore areas, in 1979 replaced by Mhast (offshore) / UTM zone 32S (CRS code 3354), from
     * which this CRS differs by approximately 10m.
     */
    public const EPSG_MHAST_ONSHORE_UTM_ZONE_32S = 'urn:ogc:def:crs:EPSG::3353';

    /**
     * Minna / Nigeria East Belt
     * Extent: Nigeria east of 10°30'E.
     */
    public const EPSG_MINNA_NIGERIA_EAST_BELT = 'urn:ogc:def:crs:EPSG::26393';

    /**
     * Minna / Nigeria Mid Belt
     * Extent: Nigeria between 6°30'E and 10°30'E, shelf.
     */
    public const EPSG_MINNA_NIGERIA_MID_BELT = 'urn:ogc:def:crs:EPSG::26392';

    /**
     * Minna / Nigeria West Belt
     * Extent: Nigeria - onshore west of 6°30'E, shelf.
     */
    public const EPSG_MINNA_NIGERIA_WEST_BELT = 'urn:ogc:def:crs:EPSG::26391';

    /**
     * Minna / UTM zone 31N
     * Extent: Nigeria - offshore beyond continental shelf west of 6°E.
     */
    public const EPSG_MINNA_UTM_ZONE_31N = 'urn:ogc:def:crs:EPSG::26331';

    /**
     * Minna / UTM zone 32N
     * Extent: Nigeria - offshore deep water - east of 6°E
     * There is some use of this projected CRS in E&P to facilitate area calculations of those offshore deepwater
     * Nigerian blocks falling mainly within zone 32N but with some portion of the block west of 6°E longitude.
     */
    public const EPSG_MINNA_UTM_ZONE_32N = 'urn:ogc:def:crs:EPSG::26332';

    /**
     * MML07 Grid
     * Extent: UK - on or related to the Midland Mainline rail route from Sheffield to London
     * The CRS's definition through transformation ETRS89-GBR [OSNet v2009] to MML07-IRF (1) (code 9369) as applied to
     * ETRS89 realized through OSNet v2009 and map projection MML07-TM (code 9370) emulates the MML07 Snake projection
     * applied to ETRS89 as realized through OSNet v2001.
     */
    public const EPSG_MML07_GRID = 'urn:ogc:def:crs:EPSG::9373';

    /**
     * MMN / Argentina 2
     * Extent: Argentina - Tierra del Fuego onshore.
     */
    public const EPSG_MMN_ARGENTINA_2 = 'urn:ogc:def:crs:EPSG::9252';

    /**
     * MMS / Argentina 2
     * Extent: Argentina - Tierra del Fuego onshore.
     */
    public const EPSG_MMS_ARGENTINA_2 = 'urn:ogc:def:crs:EPSG::9254';

    /**
     * MOLDOR11 Grid
     * Extent: UK - on or related to the rail route from Manchester via Ordsall Lane and the Hope Valley to Dore
     * Junction
     * The CRS's definition through transformation ETRS89-GBR [OSNet v2009] to MOLDOR11-IRF (1) (code 9878) and map
     * projection MOLDOR11-TM (code 9879) emulates the MOLDOR11 Snake projection applied to ETRS89 as realized through
     * OSNet v2009.
     */
    public const EPSG_MOLDOR11_GRID = 'urn:ogc:def:crs:EPSG::9880';

    /**
     * @deprecated use EPSG_ETRS89_MDA_MOLDREF99_MOLDOVA_TM instead
     */
    public const EPSG_MOLDREF99_MOLDOVA_TM = 'urn:ogc:def:crs:EPSG::4026';

    /**
     * Monte Mario / Italy zone 1
     * Extent: Italy - west of 12°E.
     */
    public const EPSG_MONTE_MARIO_ITALY_ZONE_1 = 'urn:ogc:def:crs:EPSG::3003';

    /**
     * Monte Mario / Italy zone 2
     * Extent: Italy - east of 12°E including San Marino and Vatican City State.
     */
    public const EPSG_MONTE_MARIO_ITALY_ZONE_2 = 'urn:ogc:def:crs:EPSG::3004';

    /**
     * Monte Mario / TM Emilia-Romagna
     * Extent: Italy - Emilia-Romagna region
     * Replaces previous regional CRS ED50 / UTMA.
     */
    public const EPSG_MONTE_MARIO_TM_EMILIA_ROMAGNA = 'urn:ogc:def:crs:EPSG::5659';

    /**
     * Montserrat 1958 / British West Indies Grid
     * Extent: Montserrat - onshore.
     */
    public const EPSG_MONTSERRAT_1958_BRITISH_WEST_INDIES_GRID = 'urn:ogc:def:crs:EPSG::2004';

    /**
     * Moorea 87 / UTM zone 6S
     * Extent: French Polynesia - Society Islands - Moorea
     * Replaces Tahiti 52 / UTM zone 6S (CRS code 2976) in Moorea. Replaced by RGPF / UTM zone 6S, CRS code 3297.
     */
    public const EPSG_MOOREA_87_UTM_ZONE_6S = 'urn:ogc:def:crs:EPSG::3305';

    /**
     * MOP78 / UTM zone 1S
     * Extent: Wallis and Futuna - Wallis - onshore
     * Replaced by RGWF96 / UTM zone 1S (CRS code 8903).
     */
    public const EPSG_MOP78_UTM_ZONE_1S = 'urn:ogc:def:crs:EPSG::2988';

    /**
     * Mount Dillon / Tobago Grid
     * Extent: Trinidad and Tobago - Tobago - onshore.
     */
    public const EPSG_MOUNT_DILLON_TOBAGO_GRID = 'urn:ogc:def:crs:EPSG::2066';

    /**
     * Moznet / UTM zone 36S
     * Extent: Mozambique - west of 36°E.
     */
    public const EPSG_MOZNET_UTM_ZONE_36S = 'urn:ogc:def:crs:EPSG::3036';

    /**
     * Moznet / UTM zone 37S
     * Extent: Mozambique - between 36°E and 42°E.
     */
    public const EPSG_MOZNET_UTM_ZONE_37S = 'urn:ogc:def:crs:EPSG::3037';

    /**
     * Moznet / UTM zone 38S
     * Extent: Mozambique - onshore east of 36°E.
     */
    public const EPSG_MOZNET_UTM_ZONE_38S = 'urn:ogc:def:crs:EPSG::5629';

    /**
     * M'poraloko / UTM zone 32N
     * Extent: Gabon - onshore north of equator and west of 12°E.
     */
    public const EPSG_MPORALOKO_UTM_ZONE_32N = 'urn:ogc:def:crs:EPSG::26632';

    /**
     * M'poraloko / UTM zone 32S
     * Extent: Gabon - west of 12°E.
     */
    public const EPSG_MPORALOKO_UTM_ZONE_32S = 'urn:ogc:def:crs:EPSG::26692';

    /**
     * MRH21 Grid
     * Extent: UK - on or related to Midland Rail Hub, covering routes through Cardiff, Bristol, Gloucester, Derby,
     * Birmingham, Leicester, and Lincoln
     * Defined through transformation ETRS89-GBR [OSNet v2009] to MRH21-IRF (1) (code 9867) and map projection MRH21-TM
     * (code 9868). Emulates the MRH21 Snake projection applied to ETRS89 as realized through OSNet v2009. Consistent
     * with CCWGDB09 as realized through OSNet v2001.
     */
    public const EPSG_MRH21_GRID = 'urn:ogc:def:crs:EPSG::9869';

    /**
     * MTRF-2000 / UTM zone 36N
     * Extent: Saudi Arabia - west of 36°E
     * Replaces Ain el Abd / UTM zone 36N (CRS code 20436).
     */
    public const EPSG_MTRF_2000_UTM_ZONE_36N = 'urn:ogc:def:crs:EPSG::8836';

    /**
     * MTRF-2000 / UTM zone 37N
     * Extent: Saudi Arabia - between 36°E and 42°E
     * Replaces Ain el Abd / UTM zone 37N (CRS code 20437).
     */
    public const EPSG_MTRF_2000_UTM_ZONE_37N = 'urn:ogc:def:crs:EPSG::8837';

    /**
     * MTRF-2000 / UTM zone 38N
     * Extent: Saudi Arabia - between of 42°E and 48°E
     * Replaces Ain el Abd / UTM zone 38N (CRS code 20438).
     */
    public const EPSG_MTRF_2000_UTM_ZONE_38N = 'urn:ogc:def:crs:EPSG::8838';

    /**
     * MTRF-2000 / UTM zone 39N
     * Extent: Saudi Arabia - between 48°E and 54°E
     * Replaces Ain el Abd / UTM zone 39N (CRS code 20439).
     */
    public const EPSG_MTRF_2000_UTM_ZONE_39N = 'urn:ogc:def:crs:EPSG::8839';

    /**
     * MTRF-2000 / UTM zone 40N
     * Extent: Saudi Arabia - east of 54°E
     * Replaces Ain el Abd / UTM zone 40N (CRS code 20440).
     */
    public const EPSG_MTRF_2000_UTM_ZONE_40N = 'urn:ogc:def:crs:EPSG::8840';

    /**
     * MWC18 Grid
     * Extent: UK - on or related to the rail route from Manchester via Wigan and Liverpool to Chester
     * Defined through transformation ETRS89-GBR [OSNet v2009] to MWC18-IRF (1) (code 10108) and map projection
     * MWC18-TM (code 10127). Emulates the MWC18 Snake projection applied to ETRS89 as realized through OSNet v2009.
     */
    public const EPSG_MWC18_GRID = 'urn:ogc:def:crs:EPSG::20002';

    /**
     * NAD27(76) / MTM zone 10
     * Extent: Canada - Ontario - between 81°W and 78°W: south of 46°N in area to west of 80°15'W, south of 47°N
     * in area between 80°15'W and 79°30'W, entire province between 79°30'W and 78°W.
     */
    public const EPSG_NAD27_76_MTM_ZONE_10 = 'urn:ogc:def:crs:EPSG::2019';

    /**
     * NAD27(76) / MTM zone 11
     * Extent: Canada - Ontario - south of 46°N and west of 81°W.
     */
    public const EPSG_NAD27_76_MTM_ZONE_11 = 'urn:ogc:def:crs:EPSG::2020';

    /**
     * NAD27(76) / MTM zone 12
     * Extent: Canada - Ontario - between 82°30'W and 79°30'W: north of 46°N in area between 82°30'W and 80°15'W,
     * north of 47°N in area between 80°15'W and 79°30'W.
     */
    public const EPSG_NAD27_76_MTM_ZONE_12 = 'urn:ogc:def:crs:EPSG::2021';

    /**
     * NAD27(76) / MTM zone 13
     * Extent: Canada - Ontario - between 85°30'W and 82°30'W and north of 46°N.
     */
    public const EPSG_NAD27_76_MTM_ZONE_13 = 'urn:ogc:def:crs:EPSG::2022';

    /**
     * NAD27(76) / MTM zone 14
     * Extent: Canada - Ontario - between 88°30'W and 85°30'W.
     */
    public const EPSG_NAD27_76_MTM_ZONE_14 = 'urn:ogc:def:crs:EPSG::2023';

    /**
     * NAD27(76) / MTM zone 15
     * Extent: Canada - Ontario - between 91°30'W and 88°30'W.
     */
    public const EPSG_NAD27_76_MTM_ZONE_15 = 'urn:ogc:def:crs:EPSG::2024';

    /**
     * NAD27(76) / MTM zone 16
     * Extent: Canada - Ontario - between 94°30'W and 91°30'W.
     */
    public const EPSG_NAD27_76_MTM_ZONE_16 = 'urn:ogc:def:crs:EPSG::2025';

    /**
     * NAD27(76) / MTM zone 17
     * Extent: Canada - Ontario - west of 94°30'W.
     */
    public const EPSG_NAD27_76_MTM_ZONE_17 = 'urn:ogc:def:crs:EPSG::2026';

    /**
     * NAD27(76) / MTM zone 8
     * Extent: Canada - Ontario - east of 75°W.
     */
    public const EPSG_NAD27_76_MTM_ZONE_8 = 'urn:ogc:def:crs:EPSG::2017';

    /**
     * NAD27(76) / MTM zone 9
     * Extent: Canada - Ontario - between 78°W and 75°W.
     */
    public const EPSG_NAD27_76_MTM_ZONE_9 = 'urn:ogc:def:crs:EPSG::2018';

    /**
     * NAD27(76) / UTM zone 15N
     * Extent: Canada - Ontario - west of 90°W
     * Replaces NAD27 / UTM zone 15N (code 26715).
     */
    public const EPSG_NAD27_76_UTM_ZONE_15N = 'urn:ogc:def:crs:EPSG::2027';

    /**
     * NAD27(76) / UTM zone 16N
     * Extent: Canada - Ontario - between 90°W and 84°W
     * Replaces NAD27 / UTM zone 16N (code 26716).
     */
    public const EPSG_NAD27_76_UTM_ZONE_16N = 'urn:ogc:def:crs:EPSG::2028';

    /**
     * NAD27(76) / UTM zone 17N
     * Extent: Canada - Ontario - between 84°W and 78°W
     * Replaces NAD27 / UTM zone 17N (code 26717).
     */
    public const EPSG_NAD27_76_UTM_ZONE_17N = 'urn:ogc:def:crs:EPSG::2029';

    /**
     * NAD27(76) / UTM zone 18N
     * Extent: Canada - Ontario - east of 78°W
     * Replaces NAD27 / UTM zone 18N (code 26718).
     */
    public const EPSG_NAD27_76_UTM_ZONE_18N = 'urn:ogc:def:crs:EPSG::2030';

    /**
     * NAD27 / Alabama East
     * Extent: USA - Alabama east of approximately 86°37'W - counties Barbour; Bullock; Calhoun; Chambers; Cherokee;
     * Clay; Cleburne; Coffee; Coosa; Covington; Crenshaw; Dale; DeKalb; Elmore; Etowah; Geneva; Henry; Houston;
     * Jackson; Lee; Macon; Madison; Marshall; Montgomery; Pike; Randolph; Russell; St Clair; Talladega; Tallapoosa.
     */
    public const EPSG_NAD27_ALABAMA_EAST = 'urn:ogc:def:crs:EPSG::26729';

    /**
     * NAD27 / Alabama West
     * Extent: USA - Alabama west of approximately 86°37'W - counties Autauga; Baldwin; Bibb; Blount; Butler; Chilton;
     * Choctaw; Clarke; Colbert; Conecuh; Cullman; Dallas; Escambia; Fayette; Franklin; Greene; Hale; Jefferson; Lamar;
     * Lauderdale; Lawrence; Limestone; Lowndes; Marengo; Marion; Mobile; Monroe; Morgan; Perry; Pickens; Shelby;
     * Sumter; Tuscaloosa; Walker; Washington; Wilcox; Winston.
     */
    public const EPSG_NAD27_ALABAMA_WEST = 'urn:ogc:def:crs:EPSG::26730';

    /**
     * NAD27 / Alaska Albers
     * Extent: USA - Alaska.
     */
    public const EPSG_NAD27_ALASKA_ALBERS = 'urn:ogc:def:crs:EPSG::2964';

    /**
     * NAD27 / Alaska zone 1
     * Extent: USA - Alaska - east of 141°W; i.e. Panhandle.
     */
    public const EPSG_NAD27_ALASKA_ZONE_1 = 'urn:ogc:def:crs:EPSG::26731';

    /**
     * NAD27 / Alaska zone 10
     * Extent: USA - Alaska - Aleutian Islands onshore.
     */
    public const EPSG_NAD27_ALASKA_ZONE_10 = 'urn:ogc:def:crs:EPSG::26740';

    /**
     * NAD27 / Alaska zone 2
     * Extent: USA - Alaska - between 144°W and 141°W, onshore.
     */
    public const EPSG_NAD27_ALASKA_ZONE_2 = 'urn:ogc:def:crs:EPSG::26732';

    /**
     * NAD27 / Alaska zone 3
     * Extent: USA - Alaska - between 148°W and 144°W.
     */
    public const EPSG_NAD27_ALASKA_ZONE_3 = 'urn:ogc:def:crs:EPSG::26733';

    /**
     * NAD27 / Alaska zone 4
     * Extent: USA - Alaska - between 152°W and 148°W, onshore.
     */
    public const EPSG_NAD27_ALASKA_ZONE_4 = 'urn:ogc:def:crs:EPSG::26734';

    /**
     * NAD27 / Alaska zone 5
     * Extent: USA - Alaska - between 156°W and 152°W.
     */
    public const EPSG_NAD27_ALASKA_ZONE_5 = 'urn:ogc:def:crs:EPSG::26735';

    /**
     * NAD27 / Alaska zone 6
     * Extent: USA - Alaska - between 160°W and 156°W, onshore.
     */
    public const EPSG_NAD27_ALASKA_ZONE_6 = 'urn:ogc:def:crs:EPSG::26736';

    /**
     * NAD27 / Alaska zone 7
     * Extent: USA - Alaska - between 164°W and 160°W, onshore.
     */
    public const EPSG_NAD27_ALASKA_ZONE_7 = 'urn:ogc:def:crs:EPSG::26737';

    /**
     * NAD27 / Alaska zone 8
     * Extent: USA - Alaska onshore north of 54°30'N and between 168°W and 164°W.
     */
    public const EPSG_NAD27_ALASKA_ZONE_8 = 'urn:ogc:def:crs:EPSG::26738';

    /**
     * NAD27 / Alaska zone 9
     * Extent: USA - Alaska onshore north of 54°30'N and west of 168°W.
     */
    public const EPSG_NAD27_ALASKA_ZONE_9 = 'urn:ogc:def:crs:EPSG::26739';

    /**
     * NAD27 / Alberta 3TM ref merid 111 W
     * Extent: Canada - Alberta - east of 112°30'W
     * If used for rural area control markers, area of use is amended to east of 112°W; however use of NAD27 / UTM
     * zone 12N (CRS code 26712) is encouraged in these rural areas.
     */
    public const EPSG_NAD27_ALBERTA_3TM_REF_MERID_111_W = 'urn:ogc:def:crs:EPSG::3771';

    /**
     * NAD27 / Alberta 3TM ref merid 114 W
     * Extent: Canada - Alberta - between 115°30'W and 112°30'W
     * If used for rural area control markers, area of use is amended to between 116°W and 112°W; however use of
     * NAD27 / UTM zones 11N and 12N (CRS codes 26711 and 26712) is encouraged in these rural areas.
     */
    public const EPSG_NAD27_ALBERTA_3TM_REF_MERID_114_W = 'urn:ogc:def:crs:EPSG::3772';

    /**
     * NAD27 / Alberta 3TM ref merid 117 W
     * Extent: Canada - Alberta - between 118°30'W and 115°30' W
     * If used for rural area control markers, area of use is amended to between 118°W and 116°W; however use of
     * NAD27 / UTM zone 11N (CRS code 26711) is encouraged in these rural areas.
     */
    public const EPSG_NAD27_ALBERTA_3TM_REF_MERID_117_W = 'urn:ogc:def:crs:EPSG::3773';

    /**
     * NAD27 / Alberta 3TM ref merid 120 W
     * Extent: Canada - Alberta - west of 118°30' W
     * If used for rural area control markers, area of use is amended to west of 118°W; however use of NAD27 / UTM
     * zone 11N (CRS code 26711) encouraged in these rural areas.
     */
    public const EPSG_NAD27_ALBERTA_3TM_REF_MERID_120_W = 'urn:ogc:def:crs:EPSG::3800';

    /**
     * NAD27 / Arizona Central
     * Extent: USA - Arizona - counties Coconino; Maricopa; Pima; Pinal; Santa Cruz; Yavapai.
     */
    public const EPSG_NAD27_ARIZONA_CENTRAL = 'urn:ogc:def:crs:EPSG::26749';

    /**
     * NAD27 / Arizona East
     * Extent: USA - Arizona - counties Apache; Cochise; Gila; Graham; Greenlee; Navajo.
     */
    public const EPSG_NAD27_ARIZONA_EAST = 'urn:ogc:def:crs:EPSG::26748';

    /**
     * NAD27 / Arizona West
     * Extent: USA - Arizona - counties of La Paz; Mohave; Yuma.
     */
    public const EPSG_NAD27_ARIZONA_WEST = 'urn:ogc:def:crs:EPSG::26750';

    /**
     * NAD27 / Arkansas North
     * Extent: USA - Arkansas - counties of Baxter; Benton; Boone; Carroll; Clay; Cleburne; Conway; Craighead;
     * Crawford; Crittenden; Cross; Faulkner; Franklin; Fulton; Greene; Independence; Izard; Jackson; Johnson;
     * Lawrence; Logan; Madison; Marion; Mississippi; Newton; Perry; Poinsett; Pope; Randolph; Scott; Searcy;
     * Sebastian; Sharp; St Francis; Stone; Van Buren; Washington; White; Woodruff; Yell.
     */
    public const EPSG_NAD27_ARKANSAS_NORTH = 'urn:ogc:def:crs:EPSG::26751';

    /**
     * NAD27 / Arkansas South
     * Extent: USA - Arkansas - counties Arkansas; Ashley; Bradley; Calhoun; Chicot; Clark; Cleveland; Columbia;
     * Dallas; Desha; Drew; Garland; Grant; Hempstead; Hot Spring; Howard; Jefferson; Lafayette; Lee; Lincoln; Little
     * River; Lonoke; Miller; Monroe; Montgomery; Nevada; Ouachita; Phillips; Pike; Polk; Prairie; Pulaski; Saline;
     * Sevier; Union.
     */
    public const EPSG_NAD27_ARKANSAS_SOUTH = 'urn:ogc:def:crs:EPSG::26752';

    /**
     * NAD27 / BLM 10N (ftUS)
     * Extent: USA - between 126°W and 120°W - California; Oregon; Washington.
     */
    public const EPSG_NAD27_BLM_10N_FTUS = 'urn:ogc:def:crs:EPSG::4410';

    /**
     * NAD27 / BLM 11N (ftUS)
     * Extent: USA - between 120°W and 114°W - California, Idaho, Nevada, Oregon, Washington.
     */
    public const EPSG_NAD27_BLM_11N_FTUS = 'urn:ogc:def:crs:EPSG::4411';

    /**
     * NAD27 / BLM 12N (ftUS)
     * Extent: USA - between 114°W and 108°W - Arizona; Colorado; Idaho; Montana; New Mexico; Utah; Wyoming.
     */
    public const EPSG_NAD27_BLM_12N_FTUS = 'urn:ogc:def:crs:EPSG::4412';

    /**
     * NAD27 / BLM 13N (ftUS)
     * Extent: USA - between 108°W and 102°W - Colorado; Montana; Nebraska; New Mexico; North Dakota; Oklahoma; South
     * Dakota; Texas; Wyoming.
     */
    public const EPSG_NAD27_BLM_13N_FTUS = 'urn:ogc:def:crs:EPSG::4413';

    /**
     * NAD27 / BLM 14N (ftUS)
     * Extent: USA - between 102°W and 96°W. Iowa; Kansas; Minnesota; Nebraska; North Dakota; Oklahoma; South Dakota;
     * Texas; Gulf of Mexico west of approximately 96°W - leasing areas Matagorda Island, Mustang Island, North Padre
     * Island and South Padre Island; outer continental shelf (GoM OCS) protraction areas Corpus Christi, Port Isabel.
     */
    public const EPSG_NAD27_BLM_14N_FTUS = 'urn:ogc:def:crs:EPSG::32064';

    /**
     * NAD27 / BLM 15N (ftUS)
     * Extent: USA - between 96°W and 90°W - Arkansas; Illinois; Iowa; Kansas; Louisiana; Michigan; Minnesota;
     * Mississippi; Missouri; Nebraska; Oklahoma; Tennessee; Texas; Wisconsin; Gulf of Mexico outer continental shelf
     * (GoM OCS) between approximately 96°W and 90°W - leasing areas Brazos, Galveston, High Island; Sabine Pass;
     * West Cameron, East Cameron, Vermilion, South Marsh Island, Eugene Island, Ship Shoal, South Pelto, Bay Marchand,
     * South Timbalier, Grand Isle; protraction areas East Breaks, Alaminos Canyon, Garden Banks, Keathley Canyon,
     * Sigsbee Escarpment, Ewing Bank, Green Canyon, Walker Ridge, Amery Terrace.
     */
    public const EPSG_NAD27_BLM_15N_FTUS = 'urn:ogc:def:crs:EPSG::32065';

    /**
     * NAD27 / BLM 16N (ftUS)
     * Extent: USA - between 90°W and 84°W - Alabama; Arkansas; Florida; Georgia; Indiana; Illinois; Kentucky;
     * Louisiana; Michigan; Minnesota; Mississippi; Missouri; North Carolina; Ohio; Tennessee; Wisconsin; Gulf of
     * Mexico outer continental shelf (GoM OCS) between approximately 90°W and 84°W - leasing areas Grand Isle, West
     * Delta, South Pass, Breton Sound, Main Pass, Chandeleur; protraction areas Mobile, Viosca Knoll, Mississippi
     * Canyon, Atwater Valley, Lund, Lund South, Pensacola, Destin Dome, De Soto Canyon, Lloyd Ridge, Henderson,
     * Florida Plain, Campeche Escarpment, Apalachicola, Florida Middle Ground, The Elbow, Vernon Basin, Howell Hook,
     * Rankin.
     */
    public const EPSG_NAD27_BLM_16N_FTUS = 'urn:ogc:def:crs:EPSG::32066';

    /**
     * NAD27 / BLM 17N (ftUS)
     * Extent: USA - between 84°W and 78°W - Florida; Georgia; Maryland; Michigan; New York; North Carolina; Ohio;
     * Pennsylvania; South Carolina; Tennessee; Virginia; West Virginia; Gulf of Mexico outer continental shelf (GoM
     * OCS) east of approximately 84°W - protraction areas Gainesville; Tarpon Springs; St Petersburg; Charlotte
     * Harbor; Pulley Ridge; Dry Tortugas; Tortugas Valley; Miami; Key West.
     */
    public const EPSG_NAD27_BLM_17N_FTUS = 'urn:ogc:def:crs:EPSG::32067';

    /**
     * NAD27 / BLM 18N (ftUS)
     * Extent: USA - between 78°W and 72°W - Connecticut; Delaware; District of Columbia (DC); Maryland;
     * Massachusetts; New Hampshire; New Jersey; New York; North Carolina; Pennsylvania; Virginia; Vermont.
     */
    public const EPSG_NAD27_BLM_18N_FTUS = 'urn:ogc:def:crs:EPSG::4418';

    /**
     * NAD27 / BLM 19N (ftUS)
     * Extent: USA - between 72°W and 66°W - Connecticut; Maine; Massachusetts; New Hampshire; New York (Long
     * Island); Rhode Island; Vermont.
     */
    public const EPSG_NAD27_BLM_19N_FTUS = 'urn:ogc:def:crs:EPSG::4419';

    /**
     * NAD27 / BLM 1N (ftUS)
     * Extent: USA - between 180°W and 174°W - Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_BLM_1N_FTUS = 'urn:ogc:def:crs:EPSG::4401';

    /**
     * NAD27 / BLM 2N (ftUS)
     * Extent: USA - between 174°W and 168°W - Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_BLM_2N_FTUS = 'urn:ogc:def:crs:EPSG::4402';

    /**
     * NAD27 / BLM 3N (ftUS)
     * Extent: USA - between 168°W and 162°W - Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_BLM_3N_FTUS = 'urn:ogc:def:crs:EPSG::4403';

    /**
     * NAD27 / BLM 4N (ftUS)
     * Extent: USA - between 162°W and 156°W - Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_BLM_4N_FTUS = 'urn:ogc:def:crs:EPSG::4404';

    /**
     * NAD27 / BLM 59N (ftUS)
     * Extent: USA - west of 174°E. Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_BLM_59N_FTUS = 'urn:ogc:def:crs:EPSG::4399';

    /**
     * NAD27 / BLM 5N (ftUS)
     * Extent: USA - between 156°W and 150°W - Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_BLM_5N_FTUS = 'urn:ogc:def:crs:EPSG::4405';

    /**
     * NAD27 / BLM 60N (ftUS)
     * Extent: USA - between 174°E and 180°E - Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_BLM_60N_FTUS = 'urn:ogc:def:crs:EPSG::4400';

    /**
     * NAD27 / BLM 6N (ftUS)
     * Extent: USA - between 150°W and 144°W - Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_BLM_6N_FTUS = 'urn:ogc:def:crs:EPSG::4406';

    /**
     * NAD27 / BLM 7N (ftUS)
     * Extent: USA - between 144°W and 138°W - Alaska.
     */
    public const EPSG_NAD27_BLM_7N_FTUS = 'urn:ogc:def:crs:EPSG::4407';

    /**
     * NAD27 / BLM 8N (ftUS)
     * Extent: USA - between 138°W and 132°W - Alaska.
     */
    public const EPSG_NAD27_BLM_8N_FTUS = 'urn:ogc:def:crs:EPSG::4408';

    /**
     * NAD27 / BLM 9N (ftUS)
     * Extent: USA - between 132°W and 126°W - Alaska.
     */
    public const EPSG_NAD27_BLM_9N_FTUS = 'urn:ogc:def:crs:EPSG::4409';

    /**
     * NAD27 / California Albers
     * Extent: USA - California.
     */
    public const EPSG_NAD27_CALIFORNIA_ALBERS = 'urn:ogc:def:crs:EPSG::3309';

    /**
     * NAD27 / California zone I
     * Extent: USA - California - counties of Del Norte; Humboldt; Lassen; Modoc; Plumas; Shasta; Siskiyou; Tehama;
     * Trinity.
     */
    public const EPSG_NAD27_CALIFORNIA_ZONE_I = 'urn:ogc:def:crs:EPSG::26741';

    /**
     * NAD27 / California zone II
     * Extent: USA - California - counties of Alpine; Amador; Butte; Colusa; El Dorado; Glenn; Lake; Mendocino; Napa;
     * Nevada; Placer; Sacramento; Sierra; Solano; Sonoma; Sutter; Yolo; Yuba.
     */
    public const EPSG_NAD27_CALIFORNIA_ZONE_II = 'urn:ogc:def:crs:EPSG::26742';

    /**
     * NAD27 / California zone III
     * Extent: USA - California - counties of Alameda; Calaveras; Contra Costa; Madera; Marin; Mariposa; Merced; Mono;
     * San Francisco; San Joaquin; San Mateo; Santa Clara; Santa Cruz; Stanislaus; Tuolumne.
     */
    public const EPSG_NAD27_CALIFORNIA_ZONE_III = 'urn:ogc:def:crs:EPSG::26743';

    /**
     * NAD27 / California zone IV
     * Extent: USA - California - counties of Fresno; Inyo; Kings; Monterey; San Benito; Tulare.
     */
    public const EPSG_NAD27_CALIFORNIA_ZONE_IV = 'urn:ogc:def:crs:EPSG::26744';

    /**
     * NAD27 / California zone V
     * Extent: USA - California - counties of Kern; San Bernardino; San Luis Obispo; Santa Barbara; Ventura.
     */
    public const EPSG_NAD27_CALIFORNIA_ZONE_V = 'urn:ogc:def:crs:EPSG::26745';

    /**
     * NAD27 / California zone VI
     * Extent: USA - California - counties of Imperial; Orange; Riverside; San Diego.
     */
    public const EPSG_NAD27_CALIFORNIA_ZONE_VI = 'urn:ogc:def:crs:EPSG::26746';

    /**
     * NAD27 / California zone VII
     * Extent: USA - California - Los Angeles county.
     */
    public const EPSG_NAD27_CALIFORNIA_ZONE_VII = 'urn:ogc:def:crs:EPSG::26799';

    /**
     * NAD27(CGQ77) / Quebec Lambert
     * Extent: Canada - Quebec
     * Replaced NAD27 / Quebec Lambert (code 32098) in 1977.
     */
    public const EPSG_NAD27_CGQ77_QUEBEC_LAMBERT = 'urn:ogc:def:crs:EPSG::2138';

    /**
     * NAD27(CGQ77) / SCoPQ zone 10
     * Extent: Canada - Quebec - west of 78°W.
     */
    public const EPSG_NAD27_CGQ77_SCOPQ_ZONE_10 = 'urn:ogc:def:crs:EPSG::2016';

    /**
     * NAD27(CGQ77) / SCoPQ zone 3
     * Extent: Canada - Quebec - east of 60°W.
     */
    public const EPSG_NAD27_CGQ77_SCOPQ_ZONE_3 = 'urn:ogc:def:crs:EPSG::2009';

    /**
     * NAD27(CGQ77) / SCoPQ zone 4
     * Extent: Canada - Quebec - between 63°W and 60°W.
     */
    public const EPSG_NAD27_CGQ77_SCOPQ_ZONE_4 = 'urn:ogc:def:crs:EPSG::2010';

    /**
     * NAD27(CGQ77) / SCoPQ zone 5
     * Extent: Canada - Quebec - between 66°W and 63°W.
     */
    public const EPSG_NAD27_CGQ77_SCOPQ_ZONE_5 = 'urn:ogc:def:crs:EPSG::2011';

    /**
     * NAD27(CGQ77) / SCoPQ zone 6
     * Extent: Canada - Quebec - between 69°W and 66°W.
     */
    public const EPSG_NAD27_CGQ77_SCOPQ_ZONE_6 = 'urn:ogc:def:crs:EPSG::2012';

    /**
     * NAD27(CGQ77) / SCoPQ zone 7
     * Extent: Canada - Quebec - between 72°W and 69°W.
     */
    public const EPSG_NAD27_CGQ77_SCOPQ_ZONE_7 = 'urn:ogc:def:crs:EPSG::2013';

    /**
     * NAD27(CGQ77) / SCoPQ zone 8
     * Extent: Canada - Quebec - between 75°W and 72°W.
     */
    public const EPSG_NAD27_CGQ77_SCOPQ_ZONE_8 = 'urn:ogc:def:crs:EPSG::2014';

    /**
     * NAD27(CGQ77) / SCoPQ zone 9
     * Extent: Canada - Quebec - between 78°W and 75°W.
     */
    public const EPSG_NAD27_CGQ77_SCOPQ_ZONE_9 = 'urn:ogc:def:crs:EPSG::2015';

    /**
     * NAD27(CGQ77) / UTM zone 17N
     * Extent: Canada - Quebec - west of 78°W
     * Replaces NAD27 / UTM zone 17N (code 26717).
     */
    public const EPSG_NAD27_CGQ77_UTM_ZONE_17N = 'urn:ogc:def:crs:EPSG::2031';

    /**
     * NAD27(CGQ77) / UTM zone 18N
     * Extent: Canada - Quebec - between 78°W and 72°W
     * Replaces NAD27 / UTM zone 18N (code 26718).
     */
    public const EPSG_NAD27_CGQ77_UTM_ZONE_18N = 'urn:ogc:def:crs:EPSG::2032';

    /**
     * NAD27(CGQ77) / UTM zone 19N
     * Extent: Canada - Quebec - between 72°W and 66°W
     * Replaces NAD27 / UTM zone 19N (code 26719).
     */
    public const EPSG_NAD27_CGQ77_UTM_ZONE_19N = 'urn:ogc:def:crs:EPSG::2033';

    /**
     * NAD27(CGQ77) / UTM zone 20N
     * Extent: Canada - Quebec - between 66°W and 60°W
     * Replaces NAD27 / UTM zone 20N (code 26720).
     */
    public const EPSG_NAD27_CGQ77_UTM_ZONE_20N = 'urn:ogc:def:crs:EPSG::2034';

    /**
     * NAD27(CGQ77) / UTM zone 21N
     * Extent: Canada - Quebec - east of 60°W
     * Replaces NAD27 / UTM zone 21N (code 26721).
     */
    public const EPSG_NAD27_CGQ77_UTM_ZONE_21N = 'urn:ogc:def:crs:EPSG::2035';

    /**
     * NAD27 / Colorado Central
     * Extent: USA - Colorado - counties Arapahoe; Chaffee; Cheyenne; Clear Creek; Delta; Denver; Douglas; Eagle; El
     * Paso; Elbert; Fremont; Garfield; Gunnison; Jefferson; Kit Carson; Lake; Lincoln; Mesa; Park; Pitkin; Summit;
     * Teller.
     */
    public const EPSG_NAD27_COLORADO_CENTRAL = 'urn:ogc:def:crs:EPSG::26754';

    /**
     * NAD27 / Colorado North
     * Extent: USA - Colorado - counties Adams; Boulder; Gilpin; Grand; Jackson; Larimer; Logan; Moffat; Morgan;
     * Phillips; Rio Blanco; Routt; Sedgwick; Washington; Weld; Yuma.
     */
    public const EPSG_NAD27_COLORADO_NORTH = 'urn:ogc:def:crs:EPSG::26753';

    /**
     * NAD27 / Colorado South
     * Extent: USA - Colorado - counties Alamosa; Archuleta; Baca; Bent; Conejos; Costilla; Crowley; Custer; Dolores;
     * Hinsdale; Huerfano; Kiowa; La Plata; Las Animas; Mineral; Montezuma; Montrose; Otero; Ouray; Prowers; Pueblo;
     * Rio Grande; Saguache; San Juan; San Miguel.
     */
    public const EPSG_NAD27_COLORADO_SOUTH = 'urn:ogc:def:crs:EPSG::26755';

    /**
     * NAD27 / Connecticut
     * Extent: USA - Connecticut.
     */
    public const EPSG_NAD27_CONNECTICUT = 'urn:ogc:def:crs:EPSG::26756';

    /**
     * NAD27 / Conus Albers
     * Extent: USA - conterminous (contiguous) lower 48 states (CONUS) - onshore
     * Replaced by NAD83 / Conus Albers (CRS code 5070).
     */
    public const EPSG_NAD27_CONUS_ALBERS = 'urn:ogc:def:crs:EPSG::5069';

    /**
     * NAD27 / Cuba Norte
     * Extent: Cuba - onshore north of 21°30'N but also including all of Isla de la Juventud.
     */
    public const EPSG_NAD27_CUBA_NORTE = 'urn:ogc:def:crs:EPSG::3795';

    /**
     * NAD27 / Cuba Sur
     * Extent: Cuba - onshore south of 21°30'N and east of 80°W.
     */
    public const EPSG_NAD27_CUBA_SUR = 'urn:ogc:def:crs:EPSG::3796';

    /**
     * NAD27 / Delaware
     * Extent: USA - Delaware.
     */
    public const EPSG_NAD27_DELAWARE = 'urn:ogc:def:crs:EPSG::26757';

    /**
     * NAD27 / Florida East
     * Extent: USA - Florida - counties of Brevard; Broward; Clay; Collier; Dade; Duval; Flagler; Glades; Hendry;
     * Highlands; Indian River; Lake; Martin; Monroe; Nassau; Okeechobee; Orange; Osceola; Palm Beach; Putnam;
     * Seminole; St Johns; St Lucie; Volusia.
     */
    public const EPSG_NAD27_FLORIDA_EAST = 'urn:ogc:def:crs:EPSG::26758';

    /**
     * NAD27 / Florida North
     * Extent: USA - Florida - counties of Alachua; Baker; Bay; Bradford; Calhoun; Columbia; Dixie; Escambia; Franklin;
     * Gadsden; Gilchrist; Gulf; Hamilton; Holmes; Jackson; Jefferson; Lafayette; Leon; Liberty; Madison; Okaloosa;
     * Santa Rosa; Suwannee; Taylor; Union; Wakulla; Walton; Washington.
     */
    public const EPSG_NAD27_FLORIDA_NORTH = 'urn:ogc:def:crs:EPSG::26760';

    /**
     * NAD27 / Florida West
     * Extent: USA - Florida - counties of Charlotte; Citrus; De Soto; Hardee; Hernando; Hillsborough; Lee; Levy;
     * Manatee; Marion; Pasco; Pinellas; Polk; Sarasota; Sumter.
     */
    public const EPSG_NAD27_FLORIDA_WEST = 'urn:ogc:def:crs:EPSG::26759';

    /**
     * NAD27 / Georgia East
     * Extent: USA - Georgia - counties of Appling; Atkinson; Bacon; Baldwin; Brantley; Bryan; Bulloch; Burke; Camden;
     * Candler; Charlton; Chatham; Clinch; Coffee; Columbia; Dodge; Echols; Effingham; Elbert; Emanuel; Evans;
     * Franklin; Glascock; Glynn; Greene; Hancock; Hart; Jeff Davis; Jefferson; Jenkins; Johnson; Laurens; Liberty;
     * Lincoln; Long; Madison; McDuffie; McIntosh; Montgomery; Oglethorpe; Pierce; Richmond; Screven; Stephens;
     * Taliaferro; Tattnall; Telfair; Toombs; Treutlen; Ware; Warren; Washington; Wayne; Wheeler; Wilkes; Wilkinson.
     */
    public const EPSG_NAD27_GEORGIA_EAST = 'urn:ogc:def:crs:EPSG::26766';

    /**
     * NAD27 / Georgia West
     * Extent: USA - Georgia - counties of Baker; Banks; Barrow; Bartow; Ben Hill; Berrien; Bibb; Bleckley; Brooks;
     * Butts; Calhoun; Carroll; Catoosa; Chattahoochee; Chattooga; Cherokee; Clarke; Clay; Clayton; Cobb; Colquitt;
     * Cook; Coweta; Crawford; Crisp; Dade; Dawson; DeKalb; Decatur; Dooly; Dougherty; Douglas; Early; Fannin; Fayette;
     * Floyd; Forsyth; Fulton; Gilmer; Gordon; Grady; Gwinnett; Habersham; Hall; Haralson; Harris; Heard; Henry;
     * Houston; Irwin; Jackson; Jasper; Jones; Lamar; Lanier; Lee; Lowndes; Lumpkin; Macon; Marion; Meriwether; Miller;
     * Mitchell; Monroe; Morgan; Murray; Muscogee; Newton; Oconee; Paulding; Peach; Pickens; Pike; Polk; Pulaski;
     * Putnam; Quitman; Rabun; Randolph; Rockdale; Schley; Seminole; Spalding; Stewart; Sumter; Talbot; Taylor;
     * Terrell; Thomas; Tift; Towns; Troup; Turner; Twiggs; Union; Upson; Walker; Walton; Webster; White; Whitfield;
     * Wilcox; Worth.
     */
    public const EPSG_NAD27_GEORGIA_WEST = 'urn:ogc:def:crs:EPSG::26767';

    /**
     * NAD27 / Idaho Central
     * Extent: USA - Idaho - counties of Blaine; Butte; Camas; Cassia; Custer; Gooding; Jerome; Lemhi; Lincoln;
     * Minidoka; Twin Falls.
     */
    public const EPSG_NAD27_IDAHO_CENTRAL = 'urn:ogc:def:crs:EPSG::26769';

    /**
     * NAD27 / Idaho East
     * Extent: USA - Idaho - counties of Bannock; Bear Lake; Bingham; Bonneville; Caribou; Clark; Franklin; Fremont;
     * Jefferson; Madison; Oneida; Power; Teton.
     */
    public const EPSG_NAD27_IDAHO_EAST = 'urn:ogc:def:crs:EPSG::26768';

    /**
     * NAD27 / Idaho West
     * Extent: USA - Idaho - counties of Ada; Adams; Benewah; Boise; Bonner; Boundary; Canyon; Clearwater; Elmore; Gem;
     * Idaho; Kootenai; Latah; Lewis; Nez Perce; Owyhee; Payette; Shoshone; Valley; Washington.
     */
    public const EPSG_NAD27_IDAHO_WEST = 'urn:ogc:def:crs:EPSG::26770';

    /**
     * NAD27 / Illinois East
     * Extent: USA - Illinois - counties of Boone; Champaign; Clark; Clay; Coles; Cook; Crawford; Cumberland; DeKalb;
     * De Witt; Douglas; Du Page; Edgar; Edwards; Effingham; Fayette; Ford; Franklin; Gallatin; Grundy; Hamilton;
     * Hardin; Iroquois; Jasper; Jefferson; Johnson; Kane; Kankakee; Kendall; La Salle; Lake; Lawrence; Livingston;
     * Macon; Marion; Massac; McHenry; McLean; Moultrie; Piatt; Pope; Richland; Saline; Shelby; Vermilion; Wabash;
     * Wayne; White; Will; Williamson.
     */
    public const EPSG_NAD27_ILLINOIS_EAST = 'urn:ogc:def:crs:EPSG::26771';

    /**
     * NAD27 / Illinois West
     * Extent: USA - Illinois - counties of Adams; Alexander; Bond; Brown; Bureau; Calhoun; Carroll; Cass; Christian;
     * Clinton; Fulton; Greene; Hancock; Henderson; Henry; Jackson; Jersey; Jo Daviess; Knox; Lee; Logan; Macoupin;
     * Madison; Marshall; Mason; McDonough; Menard; Mercer; Monroe; Montgomery; Morgan; Ogle; Peoria; Perry; Pike;
     * Pulaski; Putnam; Randolph; Rock Island; Sangamon; Schuyler; Scott; St Clair; Stark; Stephenson; Tazewell; Union;
     * Warren; Washington; Whiteside; Winnebago; Woodford.
     */
    public const EPSG_NAD27_ILLINOIS_WEST = 'urn:ogc:def:crs:EPSG::26772';

    /**
     * NAD27 / Indiana East
     * Extent: USA - Indiana - counties of Adams; Allen; Bartholomew; Blackford; Brown; Cass; Clark; DeKalb; Dearborn;
     * Decatur; Delaware; Elkhart; Fayette; Floyd; Franklin; Fulton; Grant; Hamilton; Hancock; Harrison; Henry; Howard;
     * Huntington; Jackson; Jay; Jefferson; Jennings; Johnson; Kosciusko; Lagrange; Madison; Marion; Marshall; Miami;
     * Noble; Ohio; Randolph; Ripley; Rush; Scott; Shelby; St Joseph; Steuben; Switzerland; Tipton; Union; Wabash;
     * Washington; Wayne; Wells; Whitley.
     */
    public const EPSG_NAD27_INDIANA_EAST = 'urn:ogc:def:crs:EPSG::26773';

    /**
     * NAD27 / Indiana West
     * Extent: USA - Indiana - counties of Benton; Boone; Carroll; Clay; Clinton; Crawford; Daviess; Dubois; Fountain;
     * Gibson; Greene; Hendricks; Jasper; Knox; La Porte; Lake; Lawrence; Martin; Monroe; Montgomery; Morgan; Newton;
     * Orange; Owen; Parke; Perry; Pike; Porter; Posey; Pulaski; Putnam; Spencer; Starke; Sullivan; Tippecanoe;
     * Vanderburgh; Vermillion; Vigo; Warren; Warrick; White.
     */
    public const EPSG_NAD27_INDIANA_WEST = 'urn:ogc:def:crs:EPSG::26774';

    /**
     * NAD27 / Iowa North
     * Extent: USA - Iowa - counties of Allamakee; Benton; Black Hawk; Boone; Bremer; Buchanan; Buena Vista; Butler;
     * Calhoun; Carroll; Cerro Gordo; Cherokee; Chickasaw; Clay; Clayton; Crawford; Delaware; Dickinson; Dubuque;
     * Emmet; Fayette; Floyd; Franklin; Greene; Grundy; Hamilton; Hancock; Hardin; Howard; Humboldt; Ida; Jackson;
     * Jones; Kossuth; Linn; Lyon; Marshall; Mitchell; Monona; O'Brien; Osceola; Palo Alto; Plymouth; Pocahontas; Sac;
     * Sioux; Story; Tama; Webster; Winnebago; Winneshiek; Woodbury; Worth; Wright.
     */
    public const EPSG_NAD27_IOWA_NORTH = 'urn:ogc:def:crs:EPSG::26775';

    /**
     * NAD27 / Iowa South
     * Extent: USA - Iowa - counties of Adair; Adams; Appanoose; Audubon; Cass; Cedar; Clarke; Clinton; Dallas; Davis;
     * Decatur; Des Moines; Fremont; Guthrie; Harrison; Henry; Iowa; Jasper; Jefferson; Johnson; Keokuk; Lee; Louisa;
     * Lucas; Madison; Mahaska; Marion; Mills; Monroe; Montgomery; Muscatine; Page; Polk; Pottawattamie; Poweshiek;
     * Ringgold; Scott; Shelby; Taylor; Union; Van Buren; Wapello; Warren; Washington; Wayne.
     */
    public const EPSG_NAD27_IOWA_SOUTH = 'urn:ogc:def:crs:EPSG::26776';

    /**
     * NAD27 / Kansas North
     * Extent: USA - Kansas - counties of Atchison; Brown; Cheyenne; Clay; Cloud; Decatur; Dickinson; Doniphan;
     * Douglas; Ellis; Ellsworth; Geary; Gove; Graham; Jackson; Jefferson; Jewell; Johnson; Leavenworth; Lincoln;
     * Logan; Marshall; Mitchell; Morris; Nemaha; Norton; Osborne; Ottawa; Phillips; Pottawatomie; Rawlins; Republic;
     * Riley; Rooks; Russell; Saline; Shawnee; Sheridan; Sherman; Smith; Thomas; Trego; Wabaunsee; Wallace; Washington;
     * Wyandotte.
     */
    public const EPSG_NAD27_KANSAS_NORTH = 'urn:ogc:def:crs:EPSG::26777';

    /**
     * NAD27 / Kansas South
     * Extent: USA - Kansas - counties of Allen; Anderson; Barber; Barton; Bourbon; Butler; Chase; Chautauqua;
     * Cherokee; Clark; Coffey; Comanche; Cowley; Crawford; Edwards; Elk; Finney; Ford; Franklin; Grant; Gray; Greeley;
     * Greenwood; Hamilton; Harper; Harvey; Haskell; Hodgeman; Kearny; Kingman; Kiowa; Labette; Lane; Linn; Lyon;
     * Marion; McPherson; Meade; Miami; Montgomery; Morton; Neosho; Ness; Osage; Pawnee; Pratt; Reno; Rice; Rush;
     * Scott; Sedgwick; Seward; Stafford; Stanton; Stevens; Sumner; Wichita; Wilson; Woodson.
     */
    public const EPSG_NAD27_KANSAS_SOUTH = 'urn:ogc:def:crs:EPSG::26778';

    /**
     * NAD27 / Kentucky North
     * Extent: USA - Kentucky - counties of Anderson; Bath; Boone; Bourbon; Boyd; Bracken; Bullitt; Campbell; Carroll;
     * Carter; Clark; Elliott; Fayette; Fleming; Franklin; Gallatin; Grant; Greenup; Harrison; Henry; Jefferson;
     * Jessamine; Kenton; Lawrence; Lewis; Mason; Menifee; Montgomery; Morgan; Nicholas; Oldham; Owen; Pendleton;
     * Robertson; Rowan; Scott; Shelby; Spencer; Trimble; Woodford.
     */
    public const EPSG_NAD27_KENTUCKY_NORTH = 'urn:ogc:def:crs:EPSG::26779';

    /**
     * NAD27 / Kentucky South
     * Extent: USA - Kentucky - counties of Adair; Allen; Ballard; Barren; Bell; Boyle; Breathitt; Breckinridge;
     * Butler; Caldwell; Calloway; Carlisle; Casey; Christian; Clay; Clinton; Crittenden; Cumberland; Daviess;
     * Edmonson; Estill; Floyd; Fulton; Garrard; Graves; Grayson; Green; Hancock; Hardin; Harlan; Hart; Henderson;
     * Hickman; Hopkins; Jackson; Johnson; Knott; Knox; Larue; Laurel; Lee; Leslie; Letcher; Lincoln; Livingston;
     * Logan; Lyon; Madison; Magoffin; Marion; Marshall; Martin; McCracken; McCreary; McLean; Meade; Mercer; Metcalfe;
     * Monroe; Muhlenberg; Nelson; Ohio; Owsley; Perry; Pike; Powell; Pulaski; Rockcastle; Russell; Simpson; Taylor;
     * Todd; Trigg; Union; Warren; Washington; Wayne; Webster; Whitley; Wolfe.
     */
    public const EPSG_NAD27_KENTUCKY_SOUTH = 'urn:ogc:def:crs:EPSG::26780';

    /**
     * NAD27 / Louisiana North
     * Extent: USA - Louisiana - counties of Avoyelles; Bienville; Bossier; Caddo; Caldwell; Catahoula; Claiborne;
     * Concordia; De Soto; East Carroll; Franklin; Grant; Jackson; La Salle; Lincoln; Madison; Morehouse; Natchitoches;
     * Ouachita; Rapides; Red River; Richland; Sabine; Tensas; Union; Vernon; Webster; West Carroll; Winn.
     */
    public const EPSG_NAD27_LOUISIANA_NORTH = 'urn:ogc:def:crs:EPSG::26781';

    /**
     * NAD27 / Louisiana Offshore
     * Extent: USA - central Gulf of Mexico outer continental shelf (GoM OCS) planning area, deep water portion
     * This system is NOT used for oil industry purposes. Use NAD27 / Louisiana South (CRS code 26782) in state waters
     * and on LA OCS shelf and NAD27 / BLM (CRS codes 32065-66) in OCS deep water protraction areas.
     */
    public const EPSG_NAD27_LOUISIANA_OFFSHORE = 'urn:ogc:def:crs:EPSG::32099';

    /**
     * NAD27 / Louisiana South
     * Extent: USA - Louisiana - counties of Acadia; Allen; Ascension; Assumption; Beauregard; Calcasieu; Cameron; East
     * Baton Rouge; East Feliciana; Evangeline; Iberia; Iberville; Jefferson; Jefferson Davis; Lafayette; LaFourche;
     * Livingston; Orleans; Plaquemines; Pointe Coupee; St Bernard; St Charles; St Helena; St James; St John the
     * Baptist; St Landry; St Martin; St Mary; St Tammany; Tangipahoa; Terrebonne; Vermilion; Washington; West Baton
     * Rouge; West Feliciana. Also Gulf of Mexico outer continental shelf (GoM OCS) protraction areas Sabine Pass (LA);
     * West Cameron; East Cameron; Vermilion; South Marsh Island; Eugene Island; Ship Shoal; South Pelto; Bay Marchand;
     * South Timbalier; Grand Isle; West Delta; South Pass; Main Pass; Breton Sound; Chandeleur.
     */
    public const EPSG_NAD27_LOUISIANA_SOUTH = 'urn:ogc:def:crs:EPSG::26782';

    /**
     * NAD27 / Maine East
     * Extent: USA - Maine - counties of Aroostook; Hancock; Knox; Penobscot; Piscataquis; Waldo; Washington
     * Replaced by Maine Coordinate System of 1983.
     */
    public const EPSG_NAD27_MAINE_EAST = 'urn:ogc:def:crs:EPSG::26783';

    /**
     * NAD27 / Maine West
     * Extent: USA - Maine - counties of Androscoggin; Cumberland; Franklin; Kennebec; Lincoln; Oxford; Sagadahoc;
     * Somerset; York
     * Replaced by Maine Coordinate System of 1983.
     */
    public const EPSG_NAD27_MAINE_WEST = 'urn:ogc:def:crs:EPSG::26784';

    /**
     * NAD27 / Maryland
     * Extent: USA - Maryland - counties of Allegany; Anne Arundel; Baltimore; Calvert; Caroline; Carroll; Cecil;
     * Charles; Dorchester; Frederick; Garrett; Harford; Howard; Kent; Montgomery; Prince Georges; Queen Annes;
     * Somerset; St Marys; Talbot; Washington; Wicomico; Worcester. District of Columbia (DC).
     */
    public const EPSG_NAD27_MARYLAND = 'urn:ogc:def:crs:EPSG::26785';

    /**
     * NAD27 / Massachusetts Island
     * Extent: USA - Massachusetts offshore - counties of Dukes; Nantucket.
     */
    public const EPSG_NAD27_MASSACHUSETTS_ISLAND = 'urn:ogc:def:crs:EPSG::26787';

    /**
     * NAD27 / Massachusetts Mainland
     * Extent: USA - Massachusetts onshore - counties of Barnstable; Berkshire; Bristol; Essex; Franklin; Hampden;
     * Hampshire; Middlesex; Norfolk; Plymouth; Suffolk; Worcester.
     */
    public const EPSG_NAD27_MASSACHUSETTS_MAINLAND = 'urn:ogc:def:crs:EPSG::26786';

    /**
     * NAD27 / Michigan Central
     * Extent: USA - Michigan - counties of Alcona; Alpena; Antrim; Arenac; Benzie; Charlevoix; Cheboygan; Clare;
     * Crawford; Emmet; Gladwin; Grand Traverse; Iosco; Kalkaska; Lake; Leelanau; Manistee; Mason; Missaukee;
     * Montmorency; Ogemaw; Osceola; Oscoda; Otsego; Presque Isle; Roscommon; Wexford
     * From 1964 this Lambert Conic Conformal (LCC) zone replaces the northern parts of the Transverse Mercator (TM)
     * NAD27 / Michigan East and Old Central zones (CRS codes 5623 and 5624).
     */
    public const EPSG_NAD27_MICHIGAN_CENTRAL = 'urn:ogc:def:crs:EPSG::6201';

    /**
     * NAD27 / Michigan East
     * Extent: USA - Michigan - counties of Alcona; Alpena; Arenac; Bay; Cheboygan; Chippewa; Clinton; Crawford;
     * Genesee; Gladwin; Gratiot; Hillsdale; Huron; Ingham; Iosco; Jackson; Lapeer; Lenawee; Livingston; Macomb;
     * Midland; Monroe; Montmorency; Oakland; Ogemaw; Oscoda; Otsego; Presque Isle; Roscommon; Saginaw; Sanilac;
     * Shiawassee; St Clair; Tuscola; Washtenaw; Wayne
     * Introduced 1934. After 1964, this Transverse Mercator (TM) zone replaced by NAD27 / Michigan Central and NAD27 /
     * Michigan South Lambert Conic Conformal (LCC) zones (CRS codes 6201 and 6202).
     */
    public const EPSG_NAD27_MICHIGAN_EAST = 'urn:ogc:def:crs:EPSG::5623';

    /**
     * NAD27 / Michigan North
     * Extent: USA - Michigan north of approximately 45°45'N - counties of Alger; Baraga; Chippewa; Delta; Dickinson;
     * Gogebic; Houghton; Iron; Keweenaw; Luce; Mackinac; Marquette; Menominee; Ontonagon; Schoolcraft
     * From 1964 this Lambert Conic Conformal (LCC) zone replaces the NAD27 / Michigan West Transverse Mercator (TM)
     * zone (CRS code 5625).
     */
    public const EPSG_NAD27_MICHIGAN_NORTH = 'urn:ogc:def:crs:EPSG::6966';

    /**
     * NAD27 / Michigan Old Central
     * Extent: USA - Michigan - counties of Alger; Allegan; Antrim; Barry; Benzie; Berrien; Branch; Calhoun; Cass;
     * Charlevoix; Clare; Delta; Eaton; Emmet; Grand Traverse; Ionia; Isabella; Kalamazoo; Kalkaska; Kent; Lake;
     * Leelanau; Luce; Mackinac; Manistee; Mason; Mecosta; Missaukee; Montcalm; Muskegon; Newaygo; Oceana; Osceola;
     * Ottawa; St Joseph; Schoolcraft; Van Buren; Wexford
     * Introduced 1934. After 1964, this TM zone replaced by NAD27 / Michigan North, Central and South Lambert (LCC)
     * zones (CRS codes 6966, 6201 and 6202); the NW islands area to the North zone, remainder of this zone split
     * between the Central and South zones.
     */
    public const EPSG_NAD27_MICHIGAN_OLD_CENTRAL = 'urn:ogc:def:crs:EPSG::5624';

    /**
     * NAD27 / Michigan South
     * Extent: USA - Michigan - counties of Allegan; Barry; Bay; Berrien; Branch; Calhoun; Cass; Clinton; Eaton;
     * Genesee; Gratiot; Hillsdale; Huron; Ingham; Ionia; Isabella; Jackson; Kalamazoo; Kent; Lapeer; Lenawee;
     * Livingston; Macomb; Mecosta; Midland; Monroe; Montcalm; Muskegon; Newaygo; Oakland; Oceana; Ottawa; Saginaw;
     * Sanilac; Shiawassee; St Clair; St Joseph; Tuscola; Van Buren; Washtenaw; Wayne
     * From 1964 this Lambert Conic Conformal (LCC) zone replaces the southern parts of the Transverse Mercator (TM)
     * NAD27 / Michigan East and Old Central zones (CRS codes 5623 and 5624).
     */
    public const EPSG_NAD27_MICHIGAN_SOUTH = 'urn:ogc:def:crs:EPSG::6202';

    /**
     * NAD27 / Michigan West
     * Extent: USA - Michigan - counties of Baraga; Dickinson; Gogebic; Houghton; Iron; Keweenaw; Marquette; Menominee;
     * Ontonagon
     * Introduced 1934. After 1964, this Transverse Mercator (TM) zone replaced by NAD27 / Michigan North Lambert Conic
     * Conformal (LCC) zone (CRS code 6966).
     */
    public const EPSG_NAD27_MICHIGAN_WEST = 'urn:ogc:def:crs:EPSG::5625';

    /**
     * NAD27 / Minnesota Central
     * Extent: USA - Minnesota - counties of Aitkin; Becker; Benton; Carlton; Cass; Chisago; Clay; Crow Wing; Douglas;
     * Grant; Hubbard; Isanti; Kanabec; Mille Lacs; Morrison; Otter Tail; Pine; Pope; Stearns; Stevens; Todd; Traverse;
     * Wadena; Wilkin.
     */
    public const EPSG_NAD27_MINNESOTA_CENTRAL = 'urn:ogc:def:crs:EPSG::26792';

    /**
     * NAD27 / Minnesota North
     * Extent: USA - Minnesota - counties of Beltrami; Clearwater; Cook; Itasca; Kittson; Koochiching; Lake; Lake of
     * the Woods; Mahnomen; Marshall; Norman; Pennington; Polk; Red Lake; Roseau; St Louis.
     */
    public const EPSG_NAD27_MINNESOTA_NORTH = 'urn:ogc:def:crs:EPSG::26791';

    /**
     * NAD27 / Minnesota South
     * Extent: USA - Minnesota - counties of Anoka; Big Stone; Blue Earth; Brown; Carver; Chippewa; Cottonwood; Dakota;
     * Dodge; Faribault; Fillmore; Freeborn; Goodhue; Hennepin; Houston; Jackson; Kandiyohi; Lac Qui Parle; Le Sueur;
     * Lincoln; Lyon; Martin; McLeod; Meeker; Mower; Murray; Nicollet; Nobles; Olmsted; Pipestone; Ramsey; Redwood;
     * Renville; Rice; Rock; Scott; Sherburne; Sibley; Steele; Swift; Wabasha; Waseca; Washington; Watonwan; Winona;
     * Wright; Yellow Medicine.
     */
    public const EPSG_NAD27_MINNESOTA_SOUTH = 'urn:ogc:def:crs:EPSG::26793';

    /**
     * NAD27 / Mississippi East
     * Extent: USA - Mississippi - counties of Alcorn; Attala; Benton; Calhoun; Chickasaw; Choctaw; Clarke; Clay;
     * Covington; Forrest; George; Greene; Hancock; Harrison; Itawamba; Jackson; Jasper; Jones; Kemper; Lafayette;
     * Lamar; Lauderdale; Leake; Lee; Lowndes; Marshall; Monroe; Neshoba; Newton; Noxubee; Oktibbeha; Pearl River;
     * Perry; Pontotoc; Prentiss; Scott; Smith; Stone; Tippah; Tishomingo; Union; Wayne; Webster; Winston.
     */
    public const EPSG_NAD27_MISSISSIPPI_EAST = 'urn:ogc:def:crs:EPSG::26794';

    /**
     * NAD27 / Mississippi West
     * Extent: USA - Mississippi - counties of Adams; Amite; Bolivar; Carroll; Claiborne; Coahoma; Copiah; De Soto;
     * Franklin; Grenada; Hinds; Holmes; Humphreys; Issaquena; Jefferson; Jefferson Davis; Lawrence; Leflore; Lincoln;
     * Madison; Marion; Montgomery; Panola; Pike; Quitman; Rankin; Sharkey; Simpson; Sunflower; Tallahatchie; Tate;
     * Tunica; Walthall; Warren; Washington; Wilkinson; Yalobusha; Yazoo.
     */
    public const EPSG_NAD27_MISSISSIPPI_WEST = 'urn:ogc:def:crs:EPSG::26795';

    /**
     * NAD27 / Missouri Central
     * Extent: USA - Missouri - counties of Adair; Audrain; Benton; Boone; Callaway; Camden; Carroll; Chariton;
     * Christian; Cole; Cooper; Dallas; Douglas; Greene; Grundy; Hickory; Howard; Howell; Knox; Laclede; Linn;
     * Livingston; Macon; Maries; Mercer; Miller; Moniteau; Monroe; Morgan; Osage; Ozark; Pettis; Phelps; Polk;
     * Pulaski; Putnam; Randolph; Saline; Schuyler; Scotland; Shelby; Stone; Sullivan; Taney; Texas; Webster; Wright.
     */
    public const EPSG_NAD27_MISSOURI_CENTRAL = 'urn:ogc:def:crs:EPSG::26797';

    /**
     * NAD27 / Missouri East
     * Extent: USA - Missouri - counties of Bollinger; Butler; Cape Girardeau; Carter; Clark; Crawford; Dent; Dunklin;
     * Franklin; Gasconade; Iron; Jefferson; Lewis; Lincoln; Madison; Marion; Mississippi; Montgomery; New Madrid;
     * Oregon; Pemiscot; Perry; Pike; Ralls; Reynolds; Ripley; Scott; Shannon; St Charles; St Francois; St Louis; Ste.
     * Genevieve; Stoddard; Warren; Washington; Wayne.
     */
    public const EPSG_NAD27_MISSOURI_EAST = 'urn:ogc:def:crs:EPSG::26796';

    /**
     * NAD27 / Missouri West
     * Extent: USA - Missouri - counties of Andrew; Atchison; Barry; Barton; Bates; Buchanan; Caldwell; Cass; Cedar;
     * Clay; Clinton; Dade; Daviess; DeKalb; Gentry; Harrison; Henry; Holt; Jackson; Jasper; Johnson; Lafayette;
     * Lawrence; McDonald; Newton; Nodaway; Platte; Ray; St Clair; Vernon; Worth.
     */
    public const EPSG_NAD27_MISSOURI_WEST = 'urn:ogc:def:crs:EPSG::26798';

    /**
     * NAD27 / Montana Central
     * Extent: USA - Montana - counties of Cascade; Dawson; Fergus; Garfield; Judith Basin; Lake; Lewis and Clark;
     * McCone; Meagher; Mineral; Missoula; Petroleum; Powell; Prairie; Richland; Sanders; Wibaux.
     */
    public const EPSG_NAD27_MONTANA_CENTRAL = 'urn:ogc:def:crs:EPSG::32002';

    /**
     * NAD27 / Montana North
     * Extent: USA - Montana north of approximately 47°50'N - counties of Blaine; Chouteau; Daniels; Flathead;
     * Glacier; Hill; Liberty; Lincoln; Phillips; Pondera; Roosevelt; Sheridan; Teton; Toole; Valley.
     */
    public const EPSG_NAD27_MONTANA_NORTH = 'urn:ogc:def:crs:EPSG::32001';

    /**
     * NAD27 / Montana South
     * Extent: USA - Montana - counties of Beaverhead; Big Horn; Broadwater; Carbon; Carter; Custer; Deer Lodge;
     * Fallon; Gallatin; Golden Valley; Granite; Jefferson; Madison; Musselshell; Park; Powder River; Ravalli; Rosebud;
     * Silver Bow; Stillwater; Sweet Grass; Treasure; Wheatland; Yellowstone.
     */
    public const EPSG_NAD27_MONTANA_SOUTH = 'urn:ogc:def:crs:EPSG::32003';

    /**
     * NAD27 / MTM zone 1
     * Extent: Canada - Newfoundland - onshore east of 54°30'W.
     */
    public const EPSG_NAD27_MTM_ZONE_1 = 'urn:ogc:def:crs:EPSG::32081';

    /**
     * NAD27 / MTM zone 10
     * Extent: Canada - Ontario - between 81°W and 78°W: south of 46°N in area to west of 80°15'W, south of 47°N
     * in area between 80°15'W and 79°30'W, entire province between 79°30'W and 78°W
     * Large and medium scale topographic mapping and engineering survey within City of Toronto.
     */
    public const EPSG_NAD27_MTM_ZONE_10 = 'urn:ogc:def:crs:EPSG::7991';

    /**
     * NAD27 / MTM zone 2
     * Extent: Canada - Newfoundland and Labrador between 57°30'W and 54°30'W.
     */
    public const EPSG_NAD27_MTM_ZONE_2 = 'urn:ogc:def:crs:EPSG::32082';

    /**
     * NAD27 / MTM zone 3
     * Extent: Canada - Newfoundland west of 57°30'W.
     */
    public const EPSG_NAD27_MTM_ZONE_3 = 'urn:ogc:def:crs:EPSG::32083';

    /**
     * NAD27 / MTM zone 4
     * Extent: Canada - Labrador between 63°W and 60°W.
     */
    public const EPSG_NAD27_MTM_ZONE_4 = 'urn:ogc:def:crs:EPSG::32084';

    /**
     * NAD27 / MTM zone 5
     * Extent: Canada - Labrador - 66°W to 63°W.
     */
    public const EPSG_NAD27_MTM_ZONE_5 = 'urn:ogc:def:crs:EPSG::32085';

    /**
     * NAD27 / MTM zone 6
     * Extent: Canada - Labrador - west of 66°W.
     */
    public const EPSG_NAD27_MTM_ZONE_6 = 'urn:ogc:def:crs:EPSG::32086';

    /**
     * NAD27 / MTQ Lambert
     * Extent: Canada - Quebec
     * Replaced by NAD83 / MTQ Lambert (CRS code 3798).
     */
    public const EPSG_NAD27_MTQ_LAMBERT = 'urn:ogc:def:crs:EPSG::3797';

    /**
     * NAD27 / Nebraska North
     * Extent: USA - Nebraska - counties of Antelope; Blaine; Box Butte; Boyd; Brown; Burt; Cedar; Cherry; Cuming;
     * Dakota; Dawes; Dixon; Garfield; Grant; Holt; Hooker; Keya Paha; Knox; Loup; Madison; Pierce; Rock; Sheridan;
     * Sioux; Stanton; Thomas; Thurston; Wayne; Wheeler.
     */
    public const EPSG_NAD27_NEBRASKA_NORTH = 'urn:ogc:def:crs:EPSG::32005';

    /**
     * NAD27 / Nebraska South
     * Extent: USA - Nebraska - counties of Adams; Arthur; Banner; Boone; Buffalo; Butler; Cass; Chase; Cheyenne; Clay;
     * Colfax; Custer; Dawson; Deuel; Dodge; Douglas; Dundy; Fillmore; Franklin; Frontier; Furnas; Gage; Garden;
     * Gosper; Greeley; Hall; Hamilton; Harlan; Hayes; Hitchcock; Howard; Jefferson; Johnson; Kearney; Keith; Kimball;
     * Lancaster; Lincoln; Logan; McPherson; Merrick; Morrill; Nance; Nemaha; Nuckolls; Otoe; Pawnee; Perkins; Phelps;
     * Platte; Polk; Red Willow; Richardson; Saline; Sarpy; Saunders; Scotts Bluff; Seward; Sherman; Thayer; Valley;
     * Washington; Webster; York.
     */
    public const EPSG_NAD27_NEBRASKA_SOUTH = 'urn:ogc:def:crs:EPSG::32006';

    /**
     * NAD27 / Nevada Central
     * Extent: USA - Nevada - counties of Lander; Nye.
     */
    public const EPSG_NAD27_NEVADA_CENTRAL = 'urn:ogc:def:crs:EPSG::32008';

    /**
     * NAD27 / Nevada East
     * Extent: USA - Nevada - counties of Clark; Elko; Eureka; Lincoln; White Pine.
     */
    public const EPSG_NAD27_NEVADA_EAST = 'urn:ogc:def:crs:EPSG::32007';

    /**
     * NAD27 / Nevada West
     * Extent: USA - Nevada - counties of Churchill; Douglas; Esmeralda; Humboldt; Lyon; Mineral; Pershing; Storey;
     * Washoe.
     */
    public const EPSG_NAD27_NEVADA_WEST = 'urn:ogc:def:crs:EPSG::32009';

    /**
     * NAD27 / New Brunswick Stereographic (NAD27)
     * Extent: Canada - New Brunswick
     * In use until 1979 when replaced by ATS77 / NB Stereographic (CRS code 2200).
     */
    public const EPSG_NAD27_NEW_BRUNSWICK_STEREOGRAPHIC_NAD27 = 'urn:ogc:def:crs:EPSG::5588';

    /**
     * NAD27 / New Hampshire
     * Extent: USA - New Hampshire.
     */
    public const EPSG_NAD27_NEW_HAMPSHIRE = 'urn:ogc:def:crs:EPSG::32010';

    /**
     * NAD27 / New Jersey
     * Extent: USA - New Jersey.
     */
    public const EPSG_NAD27_NEW_JERSEY = 'urn:ogc:def:crs:EPSG::32011';

    /**
     * NAD27 / New Mexico Central
     * Extent: USA - New Mexico - counties of Bernalillo; Dona Ana; Lincoln; Los Alamos; Otero; Rio Arriba; Sandoval;
     * Santa Fe; Socorro; Taos; Torrance.
     */
    public const EPSG_NAD27_NEW_MEXICO_CENTRAL = 'urn:ogc:def:crs:EPSG::32013';

    /**
     * NAD27 / New Mexico East
     * Extent: USA - New Mexico - counties of Chaves; Colfax; Curry; De Baca; Eddy; Guadalupe; Harding; Lea; Mora;
     * Quay; Roosevelt; San Miguel; Union.
     */
    public const EPSG_NAD27_NEW_MEXICO_EAST = 'urn:ogc:def:crs:EPSG::32012';

    /**
     * NAD27 / New Mexico West
     * Extent: USA - New Mexico - counties of Catron; Cibola; Grant; Hidalgo; Luna; McKinley; San Juan; Sierra;
     * Valencia.
     */
    public const EPSG_NAD27_NEW_MEXICO_WEST = 'urn:ogc:def:crs:EPSG::32014';

    /**
     * NAD27 / New York Central
     * Extent: USA - New York - counties of Broome; Cayuga; Chemung; Chenango; Cortland; Jefferson; Lewis; Madison;
     * Oneida; Onondaga; Ontario; Oswego; Schuyler; Seneca; Steuben; Tioga; Tompkins; Wayne; Yates.
     */
    public const EPSG_NAD27_NEW_YORK_CENTRAL = 'urn:ogc:def:crs:EPSG::32016';

    /**
     * NAD27 / New York East
     * Extent: USA - New York mainland - counties of Albany; Clinton; Columbia; Delaware; Dutchess; Essex; Franklin;
     * Fulton; Greene; Hamilton; Herkimer; Montgomery; Orange; Otsego; Putnam; Rensselaer; Rockland; Saratoga;
     * Schenectady; Schoharie; St Lawrence; Sullivan; Ulster; Warren; Washington; Westchester.
     */
    public const EPSG_NAD27_NEW_YORK_EAST = 'urn:ogc:def:crs:EPSG::32015';

    /**
     * NAD27 / New York Long Island
     * Extent: USA - New York - counties of Bronx; Kings; Nassau; New York; Queens; Richmond; Suffolk.
     */
    public const EPSG_NAD27_NEW_YORK_LONG_ISLAND = 'urn:ogc:def:crs:EPSG::4456';

    /**
     * NAD27 / New York West
     * Extent: USA - New York - counties of Allegany; Cattaraugus; Chautauqua; Erie; Genesee; Livingston; Monroe;
     * Niagara; Orleans; Wyoming.
     */
    public const EPSG_NAD27_NEW_YORK_WEST = 'urn:ogc:def:crs:EPSG::32017';

    /**
     * NAD27 / North Carolina
     * Extent: USA - North Carolina.
     */
    public const EPSG_NAD27_NORTH_CAROLINA = 'urn:ogc:def:crs:EPSG::32019';

    /**
     * NAD27 / North Dakota North
     * Extent: USA - North Dakota - counties of Benson; Bottineau; Burke; Cavalier; Divide; Eddy; Foster; Grand Forks;
     * Griggs; McHenry; McKenzie; McLean; Mountrial; Nelson; Pembina; Pierce; Ramsey; Renville; Rolette; Sheridan;
     * Steele; Towner; Traill; Walsh; Ward; Wells; Williams.
     */
    public const EPSG_NAD27_NORTH_DAKOTA_NORTH = 'urn:ogc:def:crs:EPSG::32020';

    /**
     * NAD27 / North Dakota South
     * Extent: USA - North Dakota - counties of Adams; Barnes; Billings; Bowman; Burleigh; Cass; Dickey; Dunn; Emmons;
     * Golden Valley; Grant; Hettinger; Kidder; LaMoure; Logan; McIntosh; Mercer; Morton; Oliver; Ransom; Richland;
     * Sargent; Sioux; Slope; Stark; Stutsman.
     */
    public const EPSG_NAD27_NORTH_DAKOTA_SOUTH = 'urn:ogc:def:crs:EPSG::32021';

    /**
     * NAD27 / Ohio North
     * Extent: USA - Ohio - counties of Allen;Ashland; Ashtabula; Auglaize; Carroll; Columbiana; Coshocton; Crawford;
     * Cuyahoga; Defiance; Delaware; Erie; Fulton; Geauga; Hancock; Hardin; Harrison; Henry; Holmes; Huron; Jefferson;
     * Knox; Lake; Logan; Lorain; Lucas; Mahoning; Marion; Medina; Mercer; Morrow; Ottawa; Paulding; Portage; Putnam;
     * Richland; Sandusky; Seneca; Shelby; Stark; Summit; Trumbull; Tuscarawas; Union; Van Wert; Wayne; Williams; Wood;
     * Wyandot.
     */
    public const EPSG_NAD27_OHIO_NORTH = 'urn:ogc:def:crs:EPSG::32022';

    /**
     * NAD27 / Ohio South
     * Extent: USA - Ohio - counties of Adams; Athens; Belmont; Brown; Butler; Champaign; Clark; Clermont; Clinton;
     * Darke; Fairfield; Fayette; Franklin; Gallia; Greene; Guernsey; Hamilton; Highland; Hocking; Jackson; Lawrence;
     * Licking; Madison; Meigs; Miami; Monroe; Montgomery; Morgan; Muskingum; Noble; Perry; Pickaway; Pike; Preble;
     * Ross; Scioto; Vinton; Warren; Washington.
     */
    public const EPSG_NAD27_OHIO_SOUTH = 'urn:ogc:def:crs:EPSG::32023';

    /**
     * NAD27 / Oklahoma North
     * Extent: USA - Oklahoma - counties of Adair; Alfalfa; Beaver; Blaine; Canadian; Cherokee; Cimarron; Craig; Creek;
     * Custer; Delaware; Dewey; Ellis; Garfield; Grant; Harper; Kay; Kingfisher; Lincoln; Logan; Major; Mayes;
     * Muskogee; Noble; Nowata; Okfuskee; Oklahoma; Okmulgee; Osage; Ottawa; Pawnee; Payne; Roger Mills; Rogers;
     * Sequoyah; Texas; Tulsa; Wagoner; Washington; Woods; Woodward.
     */
    public const EPSG_NAD27_OKLAHOMA_NORTH = 'urn:ogc:def:crs:EPSG::32024';

    /**
     * NAD27 / Oklahoma South
     * Extent: USA - Oklahoma - counties of Atoka; Beckham; Bryan; Caddo; Carter; Choctaw; Cleveland; Coal; Comanche;
     * Cotton; Garvin; Grady; Greer; Harmon; Haskell; Hughes; Jackson; Jefferson; Johnston; Kiowa; Latimer; Le Flore;
     * Love; Marshall; McClain; McCurtain; McIntosh; Murray; Pittsburg; Pontotoc; Pottawatomie; Pushmataha; Seminole;
     * Stephens; Tillman; Washita.
     */
    public const EPSG_NAD27_OKLAHOMA_SOUTH = 'urn:ogc:def:crs:EPSG::32025';

    /**
     * NAD27 / Oregon North
     * Extent: USA - Oregon - counties of Baker; Benton; Clackamas; Clatsop; Columbia; Gilliam; Grant; Hood River;
     * Jefferson; Lincoln; Linn; Marion; Morrow; Multnomah; Polk; Sherman; Tillamook; Umatilla; Union; Wallowa; Wasco;
     * Washington; Wheeler; Yamhill.
     */
    public const EPSG_NAD27_OREGON_NORTH = 'urn:ogc:def:crs:EPSG::32026';

    /**
     * NAD27 / Oregon South
     * Extent: USA - Oregon - counties of Coos; Crook; Curry; Deschutes; Douglas; Harney; Jackson; Josephine; Klamath;
     * Lake; Lane; Malheur.
     */
    public const EPSG_NAD27_OREGON_SOUTH = 'urn:ogc:def:crs:EPSG::32027';

    /**
     * NAD27 / Pennsylvania North
     * Extent: USA - Pennsylvania - counties of Bradford; Cameron; Carbon; Centre; Clarion; Clearfield; Clinton;
     * Columbia; Crawford; Elk; Erie; Forest; Jefferson; Lackawanna; Luzerne; Lycoming; McKean; Mercer; Monroe;
     * Montour; Northumberland; Pike; Potter; Sullivan; Susquehanna; Tioga; Union; Venango; Warren; Wayne; Wyoming.
     */
    public const EPSG_NAD27_PENNSYLVANIA_NORTH = 'urn:ogc:def:crs:EPSG::32028';

    /**
     * NAD27 / Pennsylvania South
     * Extent: USA - Pennsylvania - counties of Adams; Allegheny; Armstrong; Beaver; Bedford; Berks; Blair; Bucks;
     * Butler; Cambria; Chester; Cumberland; Dauphin; Delaware; Fayette; Franklin; Fulton; Greene; Huntingdon; Indiana;
     * Juniata; Lancaster; Lawrence; Lebanon; Lehigh; Mifflin; Montgomery; Northampton; Perry; Philadelphia;
     * Schuylkill; Snyder; Somerset; Washington; Westmoreland; York.
     */
    public const EPSG_NAD27_PENNSYLVANIA_SOUTH = 'urn:ogc:def:crs:EPSG::4455';

    /**
     * NAD27 / Quebec Lambert
     * Extent: Canada - Quebec
     * Replaced by NAD27(CGQ77) / Quebec Lambert (code 2137) in 1977.
     */
    public const EPSG_NAD27_QUEBEC_LAMBERT = 'urn:ogc:def:crs:EPSG::32098';

    /**
     * NAD27 / Rhode Island
     * Extent: USA - Rhode Island.
     */
    public const EPSG_NAD27_RHODE_ISLAND = 'urn:ogc:def:crs:EPSG::32030';

    /**
     * NAD27 / Shackleford
     * Extent: USA - Texas
     * Replaced by NAD83 / TSMS. Care: survey data in Texas uses the US survey foot, not the International foot used by
     * this system.
     */
    public const EPSG_NAD27_SHACKLEFORD = 'urn:ogc:def:crs:EPSG::3080';

    /**
     * NAD27 / South Carolina North
     * Extent: USA - South Carolina - counties of Abbeville; Anderson; Calhoun; Cherokee; Chester; Chesterfield;
     * Darlington; Dillon; Edgefield; Fairfield; Florence; Greenville; Greenwood; Horry; Kershaw; Lancaster; Laurens;
     * Lee; Lexington; Marion; Marlboro; McCormick; Newberry; Oconee; Pickens; Richland; Saluda; Spartanburg; Sumter;
     * Union; York.
     */
    public const EPSG_NAD27_SOUTH_CAROLINA_NORTH = 'urn:ogc:def:crs:EPSG::32031';

    /**
     * NAD27 / South Carolina South
     * Extent: USA - South Carolina - counties of Aiken; Allendale; Bamberg; Barnwell; Beaufort; Berkeley; Charleston;
     * Clarendon; Colleton; Dorchester; Georgetown; Hampton; Jasper; Orangeburg; Williamsburg.
     */
    public const EPSG_NAD27_SOUTH_CAROLINA_SOUTH = 'urn:ogc:def:crs:EPSG::32033';

    /**
     * NAD27 / South Dakota North
     * Extent: USA - South Dakota - counties of Beadle; Brookings; Brown; Butte; Campbell; Clark; Codington; Corson;
     * Day; Deuel; Dewey; Edmunds; Faulk; Grant; Hamlin; Hand; Harding; Hyde; Kingsbury; Lawrence; Marshall; McPherson;
     * Meade; Perkins; Potter; Roberts; Spink; Sully; Walworth; Ziebach.
     */
    public const EPSG_NAD27_SOUTH_DAKOTA_NORTH = 'urn:ogc:def:crs:EPSG::32034';

    /**
     * NAD27 / South Dakota South
     * Extent: USA - South Dakota - counties of Aurora; Bennett; Bon Homme; Brule; Buffalo; Charles Mix; Clay; Custer;
     * Davison; Douglas; Fall River; Gregory; Haakon; Hanson; Hughes; Hutchinson; Jackson; Jerauld; Jones; Lake;
     * Lincoln; Lyman; McCook; Mellette; Miner; Minnehaha; Moody; Oglala Lakota; Pennington; Sanborn; Stanley; Todd;
     * Tripp; Turner; Union; Yankton.
     */
    public const EPSG_NAD27_SOUTH_DAKOTA_SOUTH = 'urn:ogc:def:crs:EPSG::32035';

    /**
     * NAD27 / Tennessee
     * Extent: USA - Tennessee.
     */
    public const EPSG_NAD27_TENNESSEE = 'urn:ogc:def:crs:EPSG::2204';

    /**
     * NAD27 / Texas Central
     * Extent: USA - Texas - counties of Anderson; Angelina; Bastrop; Bell; Blanco; Bosque; Brazos; Brown; Burleson;
     * Burnet; Cherokee; Coke; Coleman; Comanche; Concho; Coryell; Crane; Crockett; Culberson; Ector; El Paso; Falls;
     * Freestone; Gillespie; Glasscock; Grimes; Hamilton; Hardin; Houston; Hudspeth; Irion; Jasper; Jeff Davis; Kimble;
     * Lampasas; Lee; Leon; Liberty; Limestone; Llano; Loving; Madison; Mason; McCulloch; McLennan; Menard; Midland;
     * Milam; Mills; Montgomery; Nacogdoches; Newton; Orange; Pecos; Polk; Reagan; Reeves; Robertson; Runnels; Sabine;
     * San Augustine; San Jacinto; San Saba; Schleicher; Shelby; Sterling; Sutton; Tom Green; Travis; Trinity; Tyler;
     * Upton; Walker; Ward; Washington; Williamson; Winkler.
     */
    public const EPSG_NAD27_TEXAS_CENTRAL = 'urn:ogc:def:crs:EPSG::32039';

    /**
     * NAD27 / Texas North
     * Extent: USA - Texas - counties of: Armstrong; Briscoe; Carson; Castro; Childress; Collingsworth; Dallam; Deaf
     * Smith; Donley; Gray; Hall; Hansford; Hartley; Hemphill; Hutchinson; Lipscomb; Moore; Ochiltree; Oldham; Parmer;
     * Potter; Randall; Roberts; Sherman; Swisher; Wheeler.
     */
    public const EPSG_NAD27_TEXAS_NORTH = 'urn:ogc:def:crs:EPSG::32037';

    /**
     * NAD27 / Texas North Central
     * Extent: USA - Texas - counties of: Andrews; Archer; Bailey; Baylor; Borden; Bowie; Callahan; Camp; Cass; Clay;
     * Cochran; Collin; Cooke; Cottle; Crosby; Dallas; Dawson; Delta; Denton; Dickens; Eastland; Ellis; Erath; Fannin;
     * Fisher; Floyd; Foard; Franklin; Gaines; Garza; Grayson; Gregg; Hale; Hardeman; Harrison; Haskell; Henderson;
     * Hill; Hockley; Hood; Hopkins; Howard; Hunt; Jack; Johnson; Jones; Kaufman; Kent; King; Knox; Lamar; Lamb;
     * Lubbock; Lynn; Marion; Martin; Mitchell; Montague; Morris; Motley; Navarro; Nolan; Palo Pinto; Panola; Parker;
     * Rains; Red River; Rockwall; Rusk; Scurry; Shackelford; Smith; Somervell; Stephens; Stonewall; Tarrant; Taylor;
     * Terry; Throckmorton; Titus; Upshur; Van Zandt; Wichita; Wilbarger; Wise; Wood; Yoakum; Young.
     */
    public const EPSG_NAD27_TEXAS_NORTH_CENTRAL = 'urn:ogc:def:crs:EPSG::32038';

    /**
     * NAD27 / Texas South
     * Extent: USA - Texas - counties of Brooks; Cameron; Duval; Hidalgo; Jim Hogg; Jim Wells; Kenedy; Kleberg; Nueces;
     * San Patricio; Starr; Webb; Willacy; Zapata. Gulf of Mexico outer continental shelf (GoM OCS) protraction areas:
     * South Padre Island; North Padre Island; Mustang Island.
     */
    public const EPSG_NAD27_TEXAS_SOUTH = 'urn:ogc:def:crs:EPSG::32041';

    /**
     * NAD27 / Texas South Central
     * Extent: USA - Texas - counties of Aransas; Atascosa; Austin; Bandera; Bee; Bexar; Brazoria; Brewster; Caldwell;
     * Calhoun; Chambers; Colorado; Comal; De Witt; Dimmit; Edwards; Fayette; Fort Bend; Frio; Galveston; Goliad;
     * Gonzales; Guadalupe; Harris; Hays; Jackson; Jefferson; Karnes; Kendall; Kerr; Kinney; La Salle; Lavaca; Live
     * Oak; Matagorda; Maverick; McMullen; Medina; Presidio; Real; Refugio; Terrell; Uvalde; Val Verde; Victoria;
     * Waller; Wharton; Wilson; Zavala. Gulf of Mexico outer continental shelf (GoM OCS) protraction areas: Matagorda
     * Island; Brazos; Galveston; High Island, Sabine Pass (TX).
     */
    public const EPSG_NAD27_TEXAS_SOUTH_CENTRAL = 'urn:ogc:def:crs:EPSG::32040';

    /**
     * NAD27 / US National Atlas Equal Area
     * Extent: USA
     * Uses spherical projection formulas. USGS documentation describes sphere as derived from GRS80/WGS 84 ellipsoid
     * but that actually used is Clarke 1866. For 1:1million and smaller scale maps there is no significant difference.
     */
    public const EPSG_NAD27_US_NATIONAL_ATLAS_EQUAL_AREA = 'urn:ogc:def:crs:EPSG::9311';

    /**
     * NAD27 / Utah Central
     * Extent: USA - Utah - counties of Carbon; Duchesne; Emery; Grand; Juab; Millard; Salt Lake; Sanpete; Sevier;
     * Tooele; Uintah; Utah; Wasatch.
     */
    public const EPSG_NAD27_UTAH_CENTRAL = 'urn:ogc:def:crs:EPSG::32043';

    /**
     * NAD27 / Utah North
     * Extent: USA - Utah - counties of Box Elder; Cache; Daggett; Davis; Morgan; Rich; Summit; Weber.
     */
    public const EPSG_NAD27_UTAH_NORTH = 'urn:ogc:def:crs:EPSG::32042';

    /**
     * NAD27 / Utah South
     * Extent: USA - Utah - counties of Beaver; Garfield; Iron; Kane; Piute; San Juan; Washington; Wayne.
     */
    public const EPSG_NAD27_UTAH_SOUTH = 'urn:ogc:def:crs:EPSG::32044';

    /**
     * NAD27 / UTM zone 10N
     * Extent: North America - between 126°W and 120°W - onshore. Canada - British Columbia; Northwest Territories;
     * Nunavut; Yukon. USA - California; Oregon; Washington.
     */
    public const EPSG_NAD27_UTM_ZONE_10N = 'urn:ogc:def:crs:EPSG::26710';

    /**
     * NAD27 / UTM zone 11N
     * Extent: North America - between 120°W and 114°W - onshore. Canada - Alberta; British Columbia; Northwest
     * Territories; Nunavut. Mexico. USA - California; Idaho; Nevada; Oregon; Washington
     * In Mexico, replaced by Mexican Datum of 1993 / UTM zone 11N (code 4484). In Canada and USA, replaced by NAD83 /
     * UTM zone 11N (code 26911).
     */
    public const EPSG_NAD27_UTM_ZONE_11N = 'urn:ogc:def:crs:EPSG::26711';

    /**
     * NAD27 / UTM zone 12N
     * Extent: North America - between 114°W and 108°W. Canada - Alberta; Northwest Territories; Nunavut;
     * Saskatchewan. Mexico. USA - Arizona; Colorado; Idaho; Montana; New Mexico; Utah; Wyoming. Onshore for Mexican
     * Pacific and Canadian Arctic coasts
     * In Mexico, replaced by Mexican Datum of 1993 / UTM zone 12N (code 4485). In Canada and USA, replaced by NAD83 /
     * UTM zone 12N (code 26912).
     */
    public const EPSG_NAD27_UTM_ZONE_12N = 'urn:ogc:def:crs:EPSG::26712';

    /**
     * NAD27 / UTM zone 13N
     * Extent: North America - between 108°W and 102°W. Canada - Northwest Territories; Nunavut; Saskatchewan.
     * Mexico. USA - Colorado; Montana; Nebraska; New Mexico; North Dakota; Oklahoma; South Dakota; Texas; Wyoming.
     * Onshore for Mexican Pacific and Canadian Arctic coasts
     * In Mexico, replaced by Mexican Datum of 1993 / UTM zone 13N (code 4484). In Canada and USA, replaced by NAD83 /
     * UTM zone 13N (code 26913).
     */
    public const EPSG_NAD27_UTM_ZONE_13N = 'urn:ogc:def:crs:EPSG::26713';

    /**
     * NAD27 / UTM zone 14N
     * Extent: North America - between 102°W and 96°W. Canada - Manitoba; Nunavut; Saskatchewan. Mexico. USA - Iowa;
     * Kansas; Minnesota; Nebraska; North Dakota; Oklahoma; South Dakota; Texas. Onshore for Mexican Pacific coast and
     * Canadian Arctic but for US & Mexico Gulf of Mexico and Caribbean coasts
     * See NAD27 / BLM 14N (ftUS) (code 32064) for non-metric equivalent used in US Gulf of Mexico. In Mexico, replaced
     * by Mexicand Datum of 1993 / UTM zone 14N (code 4487). In Canada and USA, replaced by NAD83 / UTM zone 14N (code
     * 26914).
     */
    public const EPSG_NAD27_UTM_ZONE_14N = 'urn:ogc:def:crs:EPSG::26714';

    /**
     * NAD27 / UTM zone 15N
     * Extent: North America - between 96°W and 90°W. Canada - Manitoba; Nunavut; Ontario. Guatemala. Mexico. USA -
     * Arkansas; Illinois; Iowa; Kansas; Louisiana; Michigan; Minnesota; Mississippi; Missouri; Nebraska; Oklahoma;
     * Tennessee; Texas; Wisconsin. Onshore for Canadian Arctic and Central America, for Gulf of Mexico (both US and
     * Mexican sectors)
     * Replaced by NAD27(76) / UTM 15N (code 2027) in Ontario, by NAD83 / UTM 15N (code 26915) elsewhere in Canada &
     * USA, & by Mexican Datum of 1993 / UTM 15N (code 4488) in Mexico. See NAD27 / BLM 15N (ftUS) (code 32065) for
     * ftUS equivalent used in US GoM.
     */
    public const EPSG_NAD27_UTM_ZONE_15N = 'urn:ogc:def:crs:EPSG::26715';

    /**
     * NAD27 / UTM zone 16N
     * Extent: North America - between 90°W and 84°W. Belize. Canada - Manitoba; Nunavut; Ontario. Costa Rica. Cuba.
     * El Salvador. Guatemala. Honduras. Mexico. Nicaragua. USA - Alabama; Arkansas; Florida; Georgia; Indiana;
     * Illinois; Kentucky; Louisiana; Michigan; Minnesota; Mississippi; Missouri; North Carolina; Ohio; Tennessee;
     * Wisconsin. Onshore for Canadian Arctic and Central America, for Cuba and Gulf of Mexico (both US and Mexican
     * sectors)
     * Replaced by NAD27(76) / UTM 16N (code 2028) in Ontario, by NAD83 / UTM 16N (code 26916) elsewhere in Canada and
     * USA, and by Mexican Datum of 1993 / UTM 16N (code 4489) in Mexico. See NAD27 / BLM 16N (ftUS) (code 32066) for
     * ftUS equivalent used in US GoM.
     */
    public const EPSG_NAD27_UTM_ZONE_16N = 'urn:ogc:def:crs:EPSG::26716';

    /**
     * NAD27 / UTM zone 17N
     * Extent: North America - between 84°W and 78°W. Bahamas. Canada - Nunavut; Ontario; Quebec. Costa Rica. Cuba.
     * Honduras. Nicaragua. USA - Florida; Georgia; Kentucky; Maryland; Michigan; New York; North Carolina; Ohio;
     * Pennsylvania; South Carolina; Tennessee; Virginia; West Virginia. Onshore for Canadian Arctic. for US east coast
     * and Cuba, with usage in Bahamas onshore plus offshore over internal continental shelf only
     * In Ontario replaced by NAD27(76) / UTM zone 17N (code 2029). In Quebec replaced by NAD27(CGQ77) / UTM zone 17N
     * (code 2031). See NAD27 / BLM 17N (ftUS) (code 32067) for non-metric equivalent used in US Gulf of Mexico.
     */
    public const EPSG_NAD27_UTM_ZONE_17N = 'urn:ogc:def:crs:EPSG::26717';

    /**
     * NAD27 / UTM zone 18N
     * Extent: North America - between 78°W and 72°W. Bahamas. Canada - Nunavut; Ontario; Quebec. Cuba. USA -
     * Connecticut; Delaware; District of Columbia (DC); Maryland; Massachusetts; New Hampshire; New Jersey; New York;
     * North Carolina; Pennsylvania; Virginia; Vermont. Onshore for Canadian arctic. for US east coast and Cuba, with
     * usage in Bahamas onshore plus offshore over internal continental shelf only
     * In Ontario replaced by NAD27(76) / UTM zone 18N (code 2030). In Quebec replaced by NAD27(CGQ77) / UTM zone 18N
     * (code 2032).
     */
    public const EPSG_NAD27_UTM_ZONE_18N = 'urn:ogc:def:crs:EPSG::26718';

    /**
     * NAD27 / UTM zone 19N
     * Extent: North America - between 72°W and 66°W. Canada - New Brunswick; Labrador; Nunavut; Nova Scotia; Quebec.
     * USA - Connecticut; Maine; Massachusetts; New Hampshire; New York (Long Island); Rhode Island; Vermont. Onshore
     * and offshore for US and Canadian east coasts
     * In Quebec replaced by NAD27(CGQ77) / UTM zone 19N (code 2033).
     */
    public const EPSG_NAD27_UTM_ZONE_19N = 'urn:ogc:def:crs:EPSG::26719';

    /**
     * NAD27 / UTM zone 1N
     * Extent: USA - between 180°W and 174°W - Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_UTM_ZONE_1N = 'urn:ogc:def:crs:EPSG::26701';

    /**
     * NAD27 / UTM zone 20N
     * Extent: North America - between 66°W and 60°W. Canada - New Brunswick; Labrador; Nova Scotia; Nunavut; Prince
     * Edward Island; Quebec. USA offshore Atlantic
     * In Quebec replaced by NAD27(CGQ77) / UTM zone 20N (code 2034).
     */
    public const EPSG_NAD27_UTM_ZONE_20N = 'urn:ogc:def:crs:EPSG::26720';

    /**
     * NAD27 / UTM zone 21N
     * Extent: Canada between 60°W and 54°W, - Newfoundland and Labrador; Quebec
     * In Quebec replaced by NAD27(CGQ77) / UTM zone 21N (code 2035).
     */
    public const EPSG_NAD27_UTM_ZONE_21N = 'urn:ogc:def:crs:EPSG::26721';

    /**
     * NAD27 / UTM zone 22N
     * Extent: Canada between 54°W and 48°W - Newfoundland and Labrador.
     */
    public const EPSG_NAD27_UTM_ZONE_22N = 'urn:ogc:def:crs:EPSG::26722';

    /**
     * NAD27 / UTM zone 2N
     * Extent: USA - between 174°W and 168°W - Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_UTM_ZONE_2N = 'urn:ogc:def:crs:EPSG::26702';

    /**
     * NAD27 / UTM zone 3N
     * Extent: USA - between 168°W and 162°W - Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_UTM_ZONE_3N = 'urn:ogc:def:crs:EPSG::26703';

    /**
     * NAD27 / UTM zone 4N
     * Extent: USA - between 162°W and 156°W - Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_UTM_ZONE_4N = 'urn:ogc:def:crs:EPSG::26704';

    /**
     * NAD27 / UTM zone 59N
     * Extent: USA - west of 174°E. Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_UTM_ZONE_59N = 'urn:ogc:def:crs:EPSG::3370';

    /**
     * NAD27 / UTM zone 5N
     * Extent: USA - between 156°W and 150°W - Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_UTM_ZONE_5N = 'urn:ogc:def:crs:EPSG::26705';

    /**
     * NAD27 / UTM zone 60N
     * Extent: USA - between 174°E and 180°E - Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_UTM_ZONE_60N = 'urn:ogc:def:crs:EPSG::3371';

    /**
     * NAD27 / UTM zone 6N
     * Extent: USA - between 150°W and 144°W - Alaska and offshore continental shelf (OCS).
     */
    public const EPSG_NAD27_UTM_ZONE_6N = 'urn:ogc:def:crs:EPSG::26706';

    /**
     * NAD27 / UTM zone 7N
     * Extent: North America - between 144°W and 138°W. Canada - British Columbia; Yukon. USA - Alaska. Onshore for
     * western Canada & but for Alaska.
     */
    public const EPSG_NAD27_UTM_ZONE_7N = 'urn:ogc:def:crs:EPSG::26707';

    /**
     * NAD27 / UTM zone 8N
     * Extent: North America - between 138°W and 132°W - onshore. Canada - British Columbia; Northwest Territiories;
     * Yukon. USA - Alaska. Onshore for Canadian British Columbia & Arctic and for US Pacific coast including Alaska
     * panhandle.
     */
    public const EPSG_NAD27_UTM_ZONE_8N = 'urn:ogc:def:crs:EPSG::26708';

    /**
     * NAD27 / UTM zone 9N
     * Extent: North America - between 132°W and 126°W - onshore. Canada - British Columbia; Northwest Territories;
     * Yukon. USA - Alaska. Onshore for Canadian British Colombia & Arctic coasts and for the US Pacific coast
     * including Alaska panhandle.
     */
    public const EPSG_NAD27_UTM_ZONE_9N = 'urn:ogc:def:crs:EPSG::26709';

    /**
     * NAD27 / Vermont
     * Extent: USA - Vermont.
     */
    public const EPSG_NAD27_VERMONT = 'urn:ogc:def:crs:EPSG::32045';

    /**
     * NAD27 / Virginia North
     * Extent: USA - Virginia - counties of Arlington; Augusta; Bath; Caroline; Clarke; Culpeper; Fairfax; Fauquier;
     * Frederick; Greene; Highland; King George; Loudoun; Madison; Orange; Page; Prince William; Rappahannock;
     * Rockingham; Shenandoah; Spotsylvania; Stafford; Warren; Westmoreland.
     */
    public const EPSG_NAD27_VIRGINIA_NORTH = 'urn:ogc:def:crs:EPSG::32046';

    /**
     * NAD27 / Virginia South
     * Extent: USA - Virginia - counties of Accomack; Albemarle; Alleghany; Amelia; Amherst; Appomattox; Bedford;
     * Bland; Botetourt; Bristol; Brunswick; Buchanan; Buckingham; Campbell; Carroll; Charles City; Charlotte;
     * Chesapeake; Chesterfield; Colonial Heights; Craig; Cumberland; Dickenson; Dinwiddie; Essex; Floyd; Fluvanna;
     * Franklin; Giles; Gloucester; Goochland; Grayson; Greensville; Halifax; Hampton; Hanover; Henrico; Henry; Isle of
     * Wight; James City; King and Queen; King William; Lancaster; Lee; Louisa; Lunenburg; Lynchburg; Mathews;
     * Mecklenburg; Middlesex; Montgomery; Nelson; New Kent; Newport News; Norfolk; Northampton; Northumberland;
     * Norton; Nottoway; Patrick; Petersburg; Pittsylvania; Portsmouth; Powhatan; Prince Edward; Prince George;
     * Pulaski; Richmond; Roanoke; Rockbridge; Russell; Scott; Smyth; Southampton; Suffolk; Surry; Sussex; Tazewell;
     * Washington; Wise; Wythe; York.
     */
    public const EPSG_NAD27_VIRGINIA_SOUTH = 'urn:ogc:def:crs:EPSG::32047';

    /**
     * NAD27 / Washington North
     * Extent: USA - Washington - counties of Chelan; Clallam; Douglas; Ferry; Island; Jefferson; King; Kitsap;
     * Lincoln; Okanogan; Pend Oreille; San Juan; Skagit; Snohomish; Spokane; Stevens; Whatcom.
     */
    public const EPSG_NAD27_WASHINGTON_NORTH = 'urn:ogc:def:crs:EPSG::32048';

    /**
     * NAD27 / Washington South
     * Extent: USA - Washington - counties of Adams; Asotin; Benton; Clark; Columbia; Cowlitz; Franklin; Garfield;
     * Grant; Grays Harbor; Kittitas; Klickitat; Lewis; Mason; Pacific; Pierce; Skamania; Thurston; Wahkiakum; Walla
     * Walla; Whitman; Yakima.
     */
    public const EPSG_NAD27_WASHINGTON_SOUTH = 'urn:ogc:def:crs:EPSG::32049';

    /**
     * NAD27 / West Virginia North
     * Extent: USA - West Virginia - counties of Barbour; Berkeley; Brooke; Doddridge; Grant; Hampshire; Hancock;
     * Hardy; Harrison; Jefferson; Marion; Marshall; Mineral; Monongalia; Morgan; Ohio; Pleasants; Preston; Ritchie;
     * Taylor; Tucker; Tyler; Wetzel; Wirt; Wood.
     */
    public const EPSG_NAD27_WEST_VIRGINIA_NORTH = 'urn:ogc:def:crs:EPSG::32050';

    /**
     * NAD27 / West Virginia South
     * Extent: USA - West Virginia - counties of Boone; Braxton; Cabell; Calhoun; Clay; Fayette; Gilmer; Greenbrier;
     * Jackson; Kanawha; Lewis; Lincoln; Logan; Mason; McDowell; Mercer; Mingo; Monroe; Nicholas; Pendleton;
     * Pocahontas; Putnam; Raleigh; Randolph; Roane; Summers; Upshur; Wayne; Webster; Wyoming.
     */
    public const EPSG_NAD27_WEST_VIRGINIA_SOUTH = 'urn:ogc:def:crs:EPSG::32051';

    /**
     * NAD27 / Wisconsin Central
     * Extent: USA - Wisconsin - counties of Barron; Brown; Buffalo; Chippewa; Clark; Door; Dunn; Eau Claire; Jackson;
     * Kewaunee; Langlade; Lincoln; Marathon; Marinette; Menominee; Oconto; Outagamie; Pepin; Pierce; Polk; Portage;
     * Rusk; Shawano; St Croix; Taylor; Trempealeau; Waupaca; Wood.
     */
    public const EPSG_NAD27_WISCONSIN_CENTRAL = 'urn:ogc:def:crs:EPSG::32053';

    /**
     * NAD27 / Wisconsin North
     * Extent: USA - Wisconsin - counties of Ashland; Bayfield; Burnett; Douglas; Florence; Forest; Iron; Oneida;
     * Price; Sawyer; Vilas; Washburn.
     */
    public const EPSG_NAD27_WISCONSIN_NORTH = 'urn:ogc:def:crs:EPSG::32052';

    /**
     * NAD27 / Wisconsin South
     * Extent: USA - Wisconsin - counties of Adams; Calumet; Columbia; Crawford; Dane; Dodge; Fond Du Lac; Grant;
     * Green; Green Lake; Iowa; Jefferson; Juneau; Kenosha; La Crosse; Lafayette; Manitowoc; Marquette; Milwaukee;
     * Monroe; Ozaukee; Racine; Richland; Rock; Sauk; Sheboygan; Vernon; Walworth; Washington; Waukesha; Waushara;
     * Winnebago.
     */
    public const EPSG_NAD27_WISCONSIN_SOUTH = 'urn:ogc:def:crs:EPSG::32054';

    /**
     * NAD27 / Wisconsin Transverse Mercator
     * Extent: USA - Wisconsin
     * Designed as a single zone for the whole state. Replaced by NAD83 / Wisconsin Transverse Mercator (CRS code
     * 3070).
     */
    public const EPSG_NAD27_WISCONSIN_TRANSVERSE_MERCATOR = 'urn:ogc:def:crs:EPSG::3069';

    /**
     * NAD27 / Wyoming East
     * Extent: USA - Wyoming - counties of Albany; Campbell; Converse; Crook; Goshen; Laramie; Niobrara; Platte; Weston.
     */
    public const EPSG_NAD27_WYOMING_EAST = 'urn:ogc:def:crs:EPSG::32055';

    /**
     * NAD27 / Wyoming East Central
     * Extent: USA - Wyoming - counties of Big Horn; Carbon; Johnson; Natrona; Sheridan; Washakie.
     */
    public const EPSG_NAD27_WYOMING_EAST_CENTRAL = 'urn:ogc:def:crs:EPSG::32056';

    /**
     * NAD27 / Wyoming West
     * Extent: USA - Wyoming - counties of Lincoln; Sublette; Teton; Uinta.
     */
    public const EPSG_NAD27_WYOMING_WEST = 'urn:ogc:def:crs:EPSG::32058';

    /**
     * NAD27 / Wyoming West Central
     * Extent: USA - Wyoming - counties of Fremont; Hot Springs; Park; Sweetwater.
     */
    public const EPSG_NAD27_WYOMING_WEST_CENTRAL = 'urn:ogc:def:crs:EPSG::32057';

    /**
     * NAD83(2011) / Adjusted Jackson (ftUS)
     * Extent: USA - Wisconsin - Jackson county
     * Introduced in 2011 for use with the WISCORS network to emulate NAD83(HARN) / WISCRS Jackson (ftUS) (CRS code
     * 8162)  coordinates which remain the official CRS for the county.
     */
    public const EPSG_NAD83_2011_ADJUSTED_JACKSON_FTUS = 'urn:ogc:def:crs:EPSG::10516';

    /**
     * NAD83(2011) / Alabama East
     * Extent: USA - Alabama east of approximately 86°37'W - counties Barbour; Bullock; Calhoun; Chambers; Cherokee;
     * Clay; Cleburne; Coffee; Coosa; Covington; Crenshaw; Dale; DeKalb; Elmore; Etowah; Geneva; Henry; Houston;
     * Jackson; Lee; Macon; Madison; Marshall; Montgomery; Pike; Randolph; Russell; St Clair; Talladega; Tallapoosa
     * Replaces NAD83(NSRS2007) / Alabama East (CRS code 3465).
     */
    public const EPSG_NAD83_2011_ALABAMA_EAST = 'urn:ogc:def:crs:EPSG::6355';

    /**
     * NAD83(2011) / Alabama East (ftUS)
     * Extent: USA - Alabama east of approximately 86°37'W - counties Barbour; Bullock; Calhoun; Chambers; Cherokee;
     * Clay; Cleburne; Coffee; Coosa; Covington; Crenshaw; Dale; DeKalb; Elmore; Etowah; Geneva; Henry; Houston;
     * Jackson; Lee; Macon; Madison; Marshall; Montgomery; Pike; Randolph; Russell; St Clair; Talladega; Tallapoosa
     * The Federal government does not recognise this system because the State of Alabama has no legislation defining
     * the foot to be used for NAD83. US survey foot required by ALDOT. See NAD83(2011) / Alabama East (CRS code 6355)
     * for official metric definition.
     */
    public const EPSG_NAD83_2011_ALABAMA_EAST_FTUS = 'urn:ogc:def:crs:EPSG::9748';

    /**
     * NAD83(2011) / Alabama West
     * Extent: USA - Alabama west of approximately 86°37'W - counties Autauga; Baldwin; Bibb; Blount; Butler; Chilton;
     * Choctaw; Clarke; Colbert; Conecuh; Cullman; Dallas; Escambia; Fayette; Franklin; Greene; Hale; Jefferson; Lamar;
     * Lauderdale; Lawrence; Limestone; Lowndes; Marengo; Marion; Mobile; Monroe; Morgan; Perry; Pickens; Shelby;
     * Sumter; Tuscaloosa; Walker; Washington; Wilcox; Winston
     * Replaces NAD83(NSRS2007) / Alabama West (CRS code 3466).
     */
    public const EPSG_NAD83_2011_ALABAMA_WEST = 'urn:ogc:def:crs:EPSG::6356';

    /**
     * NAD83(2011) / Alabama West (ftUS)
     * Extent: USA - Alabama west of approximately 86°37'W - counties Autauga; Baldwin; Bibb; Blount; Butler; Chilton;
     * Choctaw; Clarke; Colbert; Conecuh; Cullman; Dallas; Escambia; Fayette; Franklin; Greene; Hale; Jefferson; Lamar;
     * Lauderdale; Lawrence; Limestone; Lowndes; Marengo; Marion; Mobile; Monroe; Morgan; Perry; Pickens; Shelby;
     * Sumter; Tuscaloosa; Walker; Washington; Wilcox; Winston
     * The Federal government does not recognise this system because the State of Alabama has no legislation defining
     * the foot to be used for NAD83. US survey foot required by ALDOT. See NAD83(2011) / Alabama West (CRS code 6356)
     * for official metric definition.
     */
    public const EPSG_NAD83_2011_ALABAMA_WEST_FTUS = 'urn:ogc:def:crs:EPSG::9749';

    /**
     * NAD83(2011) / Alaska Albers
     * Extent: USA - Alaska
     * Replaces NAD83(NSRS2007) / Alaska Albers (CRS code 3467).
     */
    public const EPSG_NAD83_2011_ALASKA_ALBERS = 'urn:ogc:def:crs:EPSG::6393';

    /**
     * NAD83(2011) / Alaska zone 1
     * Extent: USA - Alaska - east of 141°W; i.e. Panhandle
     * Replaces NAD83(NSRS2007) / Alaska zone (CRS code 3468).
     */
    public const EPSG_NAD83_2011_ALASKA_ZONE_1 = 'urn:ogc:def:crs:EPSG::6394';

    /**
     * NAD83(2011) / Alaska zone 10
     * Extent: USA - Alaska - Aleutian Islands onshore
     * Replaces NAD83(NSRS2007) / Alaska zone 10 (CRS code 3477).
     */
    public const EPSG_NAD83_2011_ALASKA_ZONE_10 = 'urn:ogc:def:crs:EPSG::6403';

    /**
     * NAD83(2011) / Alaska zone 2
     * Extent: USA - Alaska - between 144°W and 141°W, onshore
     * Replaces NAD83(NSRS2007) / Alaska zone 2 (CRS code 3469).
     */
    public const EPSG_NAD83_2011_ALASKA_ZONE_2 = 'urn:ogc:def:crs:EPSG::6395';

    /**
     * NAD83(2011) / Alaska zone 3
     * Extent: USA - Alaska - between 148°W and 144°W
     * Replaces NAD83(NSRS2007) / Alaska zone 3 (CRS code 3470).
     */
    public const EPSG_NAD83_2011_ALASKA_ZONE_3 = 'urn:ogc:def:crs:EPSG::6396';

    /**
     * NAD83(2011) / Alaska zone 4
     * Extent: USA - Alaska - between 152°W and 148°W, onshore
     * Replaces NAD83(NSRS2007) / Alaska zone 4 (CRS code 3471).
     */
    public const EPSG_NAD83_2011_ALASKA_ZONE_4 = 'urn:ogc:def:crs:EPSG::6397';

    /**
     * NAD83(2011) / Alaska zone 5
     * Extent: USA - Alaska - between 156°W and 152°W
     * Replaces NAD83(NSRS2007) / Alaska zone 5 (CRS code 3472).
     */
    public const EPSG_NAD83_2011_ALASKA_ZONE_5 = 'urn:ogc:def:crs:EPSG::6398';

    /**
     * NAD83(2011) / Alaska zone 6
     * Extent: USA - Alaska - between 160°W and 156°W, onshore
     * Replaces NAD83(NSRS2007) / Alaska zone 6 (CRS code 3473).
     */
    public const EPSG_NAD83_2011_ALASKA_ZONE_6 = 'urn:ogc:def:crs:EPSG::6399';

    /**
     * NAD83(2011) / Alaska zone 7
     * Extent: USA - Alaska - between 164°W and 160°W, onshore
     * Replaces NAD83(NSRS2007) / Alaska zone 7 (CRS code 3474).
     */
    public const EPSG_NAD83_2011_ALASKA_ZONE_7 = 'urn:ogc:def:crs:EPSG::6400';

    /**
     * NAD83(2011) / Alaska zone 8
     * Extent: USA - Alaska onshore north of 54°30'N and between 168°W and 164°W
     * Replaces NAD83(NSRS2007) / Alaska zone 8 (CRS code 3475).
     */
    public const EPSG_NAD83_2011_ALASKA_ZONE_8 = 'urn:ogc:def:crs:EPSG::6401';

    /**
     * NAD83(2011) / Alaska zone 9
     * Extent: USA - Alaska onshore north of 54°30'N and west of 168°W
     * Replaces NAD83(NSRS2007) / Alaska zone 9 (CRS code 3476).
     */
    public const EPSG_NAD83_2011_ALASKA_ZONE_9 = 'urn:ogc:def:crs:EPSG::6402';

    /**
     * NAD83(2011) / Amtrak NECCS21 (ft)
     * Extent: USA - parts of Connecticut, Delaware, District of Columbia (DC), Maryland, Massachusetts, New Jersey,
     * New York, Pennsylvania, Rhode Island and Virginia on or related to the Amtrak northeast corridor rail route from
     * Boston to Washington DC via New York and Philadelphia.
     */
    public const EPSG_NAD83_2011_AMTRAK_NECCS21_FT = 'urn:ogc:def:crs:EPSG::20050';

    /**
     * NAD83(2011) / Arizona Central
     * Extent: USA - Arizona - counties Coconino; Maricopa; Pima; Pinal; Santa Cruz; Yavapai
     * State law defines use of International feet (note: not US survey feet). See code 6405 for equivalent non-metric
     * definition. Replaces NAD83(NSRS2007) / Arizona Central (CRS code 3478).
     */
    public const EPSG_NAD83_2011_ARIZONA_CENTRAL = 'urn:ogc:def:crs:EPSG::6404';

    /**
     * NAD83(2011) / Arizona Central (ft)
     * Extent: USA - Arizona - counties Coconino; Maricopa; Pima; Pinal; Santa Cruz; Yavapai
     * State law defines use of International feet (note: not US survey feet). Federal definition is metric - see code
     * 6404. Replaces NAD83(NSRS2007) / Arizona Central (ft) (CRS code 3479).
     */
    public const EPSG_NAD83_2011_ARIZONA_CENTRAL_FT = 'urn:ogc:def:crs:EPSG::6405';

    /**
     * NAD83(2011) / Arizona East
     * Extent: USA - Arizona - counties Apache; Cochise; Gila; Graham; Greenlee; Navajo
     * State law defines use of International feet (note: not US survey feet). See code 6407 for equivalent non-metric
     * definition. Replaces NAD83(NSRS2007) / Arizona East (CRS code 3480).
     */
    public const EPSG_NAD83_2011_ARIZONA_EAST = 'urn:ogc:def:crs:EPSG::6406';

    /**
     * NAD83(2011) / Arizona East (ft)
     * Extent: USA - Arizona - counties Apache; Cochise; Gila; Graham; Greenlee; Navajo
     * State law defines use of International feet (note: not US survey feet). Federal definition is metric - see code
     * 6406. Replaces NAD83(NSRS2007) / Arizona East (ft) (CRS code 3481).
     */
    public const EPSG_NAD83_2011_ARIZONA_EAST_FT = 'urn:ogc:def:crs:EPSG::6407';

    /**
     * NAD83(2011) / Arizona West
     * Extent: USA - Arizona - counties of La Paz; Mohave; Yuma
     * State law defines use of International feet (note: not US survey feet). See code 6409 for equivalent non-metric
     * definition. Replaces NAD83(NSRS2007) / Arizona West (CRS code 3482).
     */
    public const EPSG_NAD83_2011_ARIZONA_WEST = 'urn:ogc:def:crs:EPSG::6408';

    /**
     * NAD83(2011) / Arizona West (ft)
     * Extent: USA - Arizona - counties of La Paz; Mohave; Yuma
     * State law defines use of International feet (note: not US survey feet). Federal definition is metric - see code
     * 6408. Replaces NAD83(NSRS2007) / Arizona West (ft) (CRS code 3483).
     */
    public const EPSG_NAD83_2011_ARIZONA_WEST_FT = 'urn:ogc:def:crs:EPSG::6409';

    /**
     * NAD83(2011) / Arkansas North
     * Extent: USA - Arkansas - counties of Baxter; Benton; Boone; Carroll; Clay; Cleburne; Conway; Craighead;
     * Crawford; Crittenden; Cross; Faulkner; Franklin; Fulton; Greene; Independence; Izard; Jackson; Johnson;
     * Lawrence; Logan; Madison; Marion; Mississippi; Newton; Perry; Poinsett; Pope; Pulaski; Randolph; Scott; Searcy;
     * Sebastian; Sharp; St Francis; Stone; Van Buren; Washington; White; Woodruff; Yell
     * State law defines use of US survey feet. See code 6411 for equivalent non-metric definition. Replaces
     * NAD83(NSRS2007) / Arkansas North (CRS code 3484).
     */
    public const EPSG_NAD83_2011_ARKANSAS_NORTH = 'urn:ogc:def:crs:EPSG::6410';

    /**
     * NAD83(2011) / Arkansas North (ftUS)
     * Extent: USA - Arkansas - counties of Baxter; Benton; Boone; Carroll; Clay; Cleburne; Conway; Craighead;
     * Crawford; Crittenden; Cross; Faulkner; Franklin; Fulton; Greene; Independence; Izard; Jackson; Johnson;
     * Lawrence; Logan; Madison; Marion; Mississippi; Newton; Perry; Poinsett; Pope; Pulaski; Randolph; Scott; Searcy;
     * Sebastian; Sharp; St Francis; Stone; Van Buren; Washington; White; Woodruff; Yell
     * State law defines use of US survey feet. Federal definition is metric - see code 6410. Replaces NAD83(NSRS2007)
     * / Arkansas North (ftUS) (CRS code 3485).
     */
    public const EPSG_NAD83_2011_ARKANSAS_NORTH_FTUS = 'urn:ogc:def:crs:EPSG::6411';

    /**
     * NAD83(2011) / Arkansas South
     * Extent: USA - Arkansas - counties Arkansas; Ashley; Bradley; Calhoun; Chicot; Clark; Cleveland; Columbia;
     * Dallas; Desha; Drew; Garland; Grant; Hempstead; Hot Spring; Howard; Jefferson; Lafayette; Lee; Lincoln; Little
     * River; Lonoke; Miller; Monroe; Montgomery; Nevada; Ouachita; Phillips; Pike; Polk; Prairie; Saline; Sevier;
     * Union
     * State law defines use of US survey feet. See code 6413 for equivalent non-metric definition. Replaces
     * NAD83(NSRS2007) / Arkansas South (CRS code 3486).
     */
    public const EPSG_NAD83_2011_ARKANSAS_SOUTH = 'urn:ogc:def:crs:EPSG::6412';

    /**
     * NAD83(2011) / Arkansas South (ftUS)
     * Extent: USA - Arkansas - counties Arkansas; Ashley; Bradley; Calhoun; Chicot; Clark; Cleveland; Columbia;
     * Dallas; Desha; Drew; Garland; Grant; Hempstead; Hot Spring; Howard; Jefferson; Lafayette; Lee; Lincoln; Little
     * River; Lonoke; Miller; Monroe; Montgomery; Nevada; Ouachita; Phillips; Pike; Polk; Prairie; Saline; Sevier;
     * Union
     * State law defines use of US survey feet. Federal definition is metric - see code 6412. Replaces NAD83(NSRS2007)
     * / Arkansas South (ftUS) (CRS code 3487).
     */
    public const EPSG_NAD83_2011_ARKANSAS_SOUTH_FTUS = 'urn:ogc:def:crs:EPSG::6413';

    /**
     * NAD83(2011) / California Albers
     * Extent: USA - California
     * Replaces NAD83(NSRS2007) / California Albers (CRS code 3488).
     */
    public const EPSG_NAD83_2011_CALIFORNIA_ALBERS = 'urn:ogc:def:crs:EPSG::6414';

    /**
     * NAD83(2011) / California zone 1
     * Extent: USA - California - counties of Del Norte; Humboldt; Lassen; Modoc; Plumas; Shasta; Siskiyou; Tehama;
     * Trinity
     * State law defines use of US survey feet. See code 6416 for equivalent non-metric definition. Replaces
     * NAD83(NSRS2007) / California zone 1 (CRS code 3489).
     */
    public const EPSG_NAD83_2011_CALIFORNIA_ZONE_1 = 'urn:ogc:def:crs:EPSG::6415';

    /**
     * NAD83(2011) / California zone 1 (ftUS)
     * Extent: USA - California - counties of Del Norte; Humboldt; Lassen; Modoc; Plumas; Shasta; Siskiyou; Tehama;
     * Trinity
     * State law defines use of US survey feet. Federal definition is metric - see code 6415. Replaces NAD83(NSRS2007)
     * / California zone 1 (ftUS) (CRS code 3490).
     */
    public const EPSG_NAD83_2011_CALIFORNIA_ZONE_1_FTUS = 'urn:ogc:def:crs:EPSG::6416';

    /**
     * NAD83(2011) / California zone 2
     * Extent: USA - California - counties of Alpine; Amador; Butte; Colusa; El Dorado; Glenn; Lake; Mendocino; Napa;
     * Nevada; Placer; Sacramento; Sierra; Solano; Sonoma; Sutter; Yolo; Yuba
     * State law defines use of US survey feet. See code 6418 for equivalent non-metric definition. Replaces
     * NAD83(NSRS2007) / California zone 2 (CRS code 3491).
     */
    public const EPSG_NAD83_2011_CALIFORNIA_ZONE_2 = 'urn:ogc:def:crs:EPSG::6417';

    /**
     * NAD83(2011) / California zone 2 (ftUS)
     * Extent: USA - California - counties of Alpine; Amador; Butte; Colusa; El Dorado; Glenn; Lake; Mendocino; Napa;
     * Nevada; Placer; Sacramento; Sierra; Solano; Sonoma; Sutter; Yolo; Yuba
     * State law defines use of US survey feet. Federal definition is metric - see code 6417. Replaces NAD83(NSRS2007)
     * / California zone 2 (ftUS) (CRS code 3492).
     */
    public const EPSG_NAD83_2011_CALIFORNIA_ZONE_2_FTUS = 'urn:ogc:def:crs:EPSG::6418';

    /**
     * NAD83(2011) / California zone 3
     * Extent: USA - California - counties of Alameda; Calaveras; Contra Costa; Madera; Marin; Mariposa; Merced; Mono;
     * San Francisco; San Joaquin; San Mateo; Santa Clara; Santa Cruz; Stanislaus; Tuolumne
     * State law defines use of US survey feet. See code 6420 for equivalent non-metric definition. Replaces
     * NAD83(NSRS2007) / California zone 3 (CRS code 3493).
     */
    public const EPSG_NAD83_2011_CALIFORNIA_ZONE_3 = 'urn:ogc:def:crs:EPSG::6419';

    /**
     * NAD83(2011) / California zone 3 (ftUS)
     * Extent: USA - California - counties of Alameda; Calaveras; Contra Costa; Madera; Marin; Mariposa; Merced; Mono;
     * San Francisco; San Joaquin; San Mateo; Santa Clara; Santa Cruz; Stanislaus; Tuolumne
     * State law defines use of US survey feet. Federal definition is metric - see code 6419. Replaces NAD83(NSRS2007)
     * / California zone 3 (ftUS) (CRS code 3494).
     */
    public const EPSG_NAD83_2011_CALIFORNIA_ZONE_3_FTUS = 'urn:ogc:def:crs:EPSG::6420';

    /**
     * NAD83(2011) / California zone 4
     * Extent: USA - California - counties of Fresno; Inyo; Kings; Monterey; San Benito; Tulare
     * State law defines use of US survey feet. See code 6422 for equivalent non-metric definition. Replaces
     * NAD83(NSRS2007) / California zone 4 (CRS code 3495).
     */
    public const EPSG_NAD83_2011_CALIFORNIA_ZONE_4 = 'urn:ogc:def:crs:EPSG::6421';

    /**
     * NAD83(2011) / California zone 4 (ftUS)
     * Extent: USA - California - counties of Fresno; Inyo; Kings; Monterey; San Benito; Tulare
     * State law defines use of US survey feet. Federal definition is metric - see code 6421. Replaces NAD83(NSRS2007)
     * / California zone 4 (ftUS) (CRS code 3496).
     */
    public const EPSG_NAD83_2011_CALIFORNIA_ZONE_4_FTUS = 'urn:ogc:def:crs:EPSG::6422';

    /**
     * NAD83(2011) / California zone 5
     * Extent: USA - California - counties of Kern; Los Angeles; San Bernardino; San Luis Obispo; Santa Barbara;
     * Ventura
     * State law defines use of US survey feet. See code 6424 for equivalent non-metric definition. Replaces
     * NAD83(NSRS2007) / California zone 5 (CRS code 3497).
     */
    public const EPSG_NAD83_2011_CALIFORNIA_ZONE_5 = 'urn:ogc:def:crs:EPSG::6423';

    /**
     * NAD83(2011) / California zone 5 (ftUS)
     * Extent: USA - California - counties of Kern; Los Angeles; San Bernardino; San Luis Obispo; Santa Barbara;
     * Ventura
     * State law defines use of US survey feet. Federal definition is metric - see code 6423. Replaces NAD83(NSRS2007)
     * / California zone 5 (ftUS) (CRS code 3498).
     */
    public const EPSG_NAD83_2011_CALIFORNIA_ZONE_5_FTUS = 'urn:ogc:def:crs:EPSG::6424';

    /**
     * NAD83(2011) / California zone 6
     * Extent: USA - California - counties of Imperial; Orange; Riverside; San Diego
     * State law defines use of US survey feet. See code 6426 for equivalent non-metric definition. Replaces
     * NAD83(NSRS2007) / California zone 6 (CRS code 3499).
     */
    public const EPSG_NAD83_2011_CALIFORNIA_ZONE_6 = 'urn:ogc:def:crs:EPSG::6425';

    /**
     * NAD83(2011) / California zone 6 (ftUS)
     * Extent: USA - California - counties of Imperial; Orange; Riverside; San Diego
     * State law defines use of US survey feet. Federal definition is metric - see code 6425. Replaces NAD83(NSRS2007)
     * / California zone 6 (ftUS) (CRS code 3500).
     */
    public const EPSG_NAD83_2011_CALIFORNIA_ZONE_6_FTUS = 'urn:ogc:def:crs:EPSG::6426';

    /**
     * NAD83(2011) / Colorado Central
     * Extent: USA - Colorado - counties Arapahoe; Chaffee; Cheyenne; Clear Creek; Delta; Denver; Douglas; Eagle; El
     * Paso; Elbert; Fremont; Garfield; Gunnison; Jefferson; Kit Carson; Lake; Lincoln; Mesa; Park; Pitkin; Summit;
     * Teller
     * State law defines use of US survey feet. See code 6428 for equivalent non-metric definition. Replaces
     * NAD83(NSRS2007) / Colorado Central (CRS code 3501).
     */
    public const EPSG_NAD83_2011_COLORADO_CENTRAL = 'urn:ogc:def:crs:EPSG::6427';
}
