<?php
return [
  // rawquery for dashboard
  'dashboard' =>
    [
      'tahapan_terakhir' => 'DECODE
        (
          PESERTA_TAHAPAN.TAHAPAN_ID,
          (
            SELECT
              X.TAHAPAN_ID
            FROM (
              SELECT
                PT.TAHAPAN_ID,
                PT.UPDATED_AT,
                MAX(PT.UPDATED_AT) OVER() AS MAX_UPDATED_AT
              FROM
                PESERTA_TAHAPAN PT
              WHERE
                PT.PESERTA_ID = PROFIL_PESERTA.id
              ORDER BY CREATED_AT DESC
            ) X
            WHERE
              X.UPDATED_AT = MAX_UPDATED_AT
              AND ROWNUM = 1
          ),
          1,
          0
        )',
      'age_group' => '
        (case
          when age <= 4
          then \'00 - 04\'
          when age >= 5 and age <= 9
          then \'05 - 09\'
          when age >= 10 and age <= 14
          then \'10 - 14\'
          when age >= 15 and age <= 19
          then \'15 - 19\'
          when age >= 20 and age <= 24
          then \'20 - 24\'
          when age >= 25 and age <= 29
          then \'25 - 29\'
          when age >= 30 and age <= 34
          then \'30 - 34\'
          when age >= 35 and age <= 39
          then \'35 - 39\'
          when age >= 40 and age <= 44
          then \'40 - 44\'
          when age >= 45 and age <= 49
          then \'45 - 49\'
          when age >= 50 and age <= 54
          then \'50 - 54\'
          when age >= 55 and age <= 59
          then \'55 - 59\'
          when age >= 60 and age <= 64
          then \'60 - 64\'
          when age >= 65 and age <= 69
          then \'65 - 69\'
          when age >= 70 and age <= 74
          then \'70 - 74\'
          else \'75+\'
        end)
      '
    ],

    // raw query profil usaha
  'profil_usaha' => [
    'count_semua_usaha' => '(
      SELECT
          count(DISTINCT peserta_profil_usaha.id)
        FROM
          PESERTA_PROFIL_USAHA
          INNER JOIN PROFIL_PESERTA PP ON PP.ID = PESERTA_PROFIL_USAHA.PESERTA_ID
        WHERE
          PP.ACTIVE = 1
          AND PP.IS_HAVE_USAHA IS NOT NULL
          AND PP.IS_HAVE_USAHA = 1
          AND PP.ID = profil_peserta.id
    )',
    'count_semua_usaha_2018' => '(
      SELECT
          count(DISTINCT peserta_pra_pkt_profil_usaha.id)
        FROM
          PESERTA_PRA_PKT_PROFIL_USAHA
          INNER JOIN peserta_pra_pkt PP ON PP.ID = PESERTA_PRA_PKT_PROFIL_USAHA.PESERTA_ID
        WHERE
          PP.IS_HAVE_USAHA IS NOT NULL
          AND PP.IS_HAVE_USAHA = 1
          AND PP.ID = peserta_pra_pkt.id
    )',
    'latest_profil_usaha' => "DECODE
        (
          PESERTA_PROFIL_USAHA.PESERTA_ID,
          (
            SELECT
              X.ID
            FROM (
              SELECT
                PPU.ID,
                CREATED_AT,
                MAX(PPU.CREATED_AT) OVER() AS MAX_CREATED_AT
              FROM
                PESERTA_PROFIL_USAHA PPU
              WHERE
                PPU.PESERTA_ID = PROFIL_PESERTA.id
              ORDER BY CREATED_AT DESC
            ) X
            WHERE
              X.CREATED_AT = MAX_CREATED_AT
              AND ROWNUM = 1
          ),
          1,
          0
        )"
  ],
  // rawquery peserta indikator 2019 - sekarang
  'peserta_indikator' => [
    'aset' => "CASE
      WHEN
        PESERTA_INDIKATORS.JENIS_INDIKATOR = 'aset' THEN
			(
			SELECT
				NILAI
			FROM
				PESERTA_INDIKATORS PI
			WHERE
				PI.PESERTA_ID = PESERTA_INDIKATORS.PESERTA_ID
				AND TANGGAL_INPUT = (
          SELECT
            MAX(PI_TGL.TANGGAL_INPUT)
          FROM
            PESERTA_INDIKATORS PI_TGL
          WHERE
            PI_TGL.PESERTA_ID = PI.PESERTA_ID
            AND PI_TGL.JENIS_INDIKATOR = PI.JENIS_INDIKATOR
            AND PI_TGL.IS_VALIDATED = 1
        )
				AND jenis_input = (
          SELECT
            MAX(PI_JNS.JENIS_INPUT )
          FROM
          PESERTA_INDIKATORS PI_JNS
          WHERE
            PI_JNS.PESERTA_ID = PI.PESERTA_ID
            AND PI_JNS.JENIS_INDIKATOR = PI.JENIS_INDIKATOR
            AND TO_CHAR(PI_JNS.TANGGAL_INPUT, 'YYYY') = TO_CHAR(PI.TANGGAL_INPUT, 'YYYY')
            AND PI_JNS.IS_VALIDATED = 1
        )
				AND PI.JENIS_INDIKATOR = 'aset'
				AND ROWNUM = 1
			) ELSE NULL
    END",
    'tenaga_kerja' => "CASE
      WHEN
        PESERTA_INDIKATORS.JENIS_INDIKATOR = 'tenaga_kerja' THEN
			(
			SELECT
				NILAI
			FROM
				PESERTA_INDIKATORS PI
			WHERE
				PI.PESERTA_ID = PESERTA_INDIKATORS.PESERTA_ID
				AND tanggal_input = (
          SELECT
            MAX(PI_TGL.tanggal_input)
          FROM
            PESERTA_INDIKATORS PI_TGL
          WHERE
            PI_TGL.PESERTA_ID = PI.PESERTA_ID
            AND PI_TGL.JENIS_INDIKATOR = PI.JENIS_INDIKATOR
            AND PI_TGL.IS_VALIDATED = 1
        )
				AND jenis_input = (
          SELECT
            MAX(PI_JNS.JENIS_INPUT )
          FROM
          PESERTA_INDIKATORS PI_JNS
          WHERE
            PI_JNS.PESERTA_ID = PI.PESERTA_ID
            AND PI_JNS.JENIS_INDIKATOR = PI.JENIS_INDIKATOR
            AND TO_CHAR(PI_JNS.TANGGAL_INPUT, 'YYYY') = TO_CHAR(PI.TANGGAL_INPUT, 'YYYY')
            AND PI_JNS.IS_VALIDATED = 1
        )
				AND PI.JENIS_INDIKATOR = 'tenaga_kerja'
				AND ROWNUM = 1
			) ELSE NULL
		END",
  ],

  // rawquery peserta indikator untuk peserta 2018
  'peserta_indikator_2018' => [
    'aset' => "CASE
      WHEN
        PESERTA_INDIKATOR_PRA.JENIS_INDIKATOR = 'aset' THEN
			(
			SELECT
				NILAI
			FROM
				PESERTA_INDIKATOR_PRA PI
			WHERE
				PI.PESERTA_ID = PESERTA_INDIKATOR_PRA.PESERTA_ID
				AND TANGGAL_INPUT = (
          SELECT
            MAX(PI_TGL.TANGGAL_INPUT)
          FROM
            PESERTA_INDIKATOR_PRA PI_TGL
          WHERE
            PI_TGL.PESERTA_ID = PI.PESERTA_ID
            AND PI_TGL.JENIS_INDIKATOR = PI.JENIS_INDIKATOR
            AND PI_TGL.IS_VALIDATED = 1
        )
				AND jenis_input = (
          SELECT
            MAX(PI_JNS.jenis_input )
          FROM
          PESERTA_INDIKATOR_PRA PI_JNS
          WHERE
            PI_JNS.PESERTA_ID = PI.PESERTA_ID
            AND PI_JNS.JENIS_INDIKATOR = PI.JENIS_INDIKATOR
            AND PI_JNS.IS_VALIDATED = 1
        )
				AND PI.JENIS_INDIKATOR = 'aset'
				AND ROWNUM = 1
			) ELSE NULL
    END",
    'tenaga_kerja' => "CASE
      WHEN
        PESERTA_INDIKATOR_PRA.JENIS_INDIKATOR = 'tenaga_kerja' THEN
			(
			SELECT
				NILAI
			FROM
				PESERTA_INDIKATOR_PRA PI
			WHERE
				PI.PESERTA_ID = PESERTA_INDIKATOR_PRA.PESERTA_ID
				AND tanggal_input = (
          SELECT
            MAX(PI_TGL.tanggal_input)
          FROM
            PESERTA_INDIKATOR_PRA PI_TGL
          WHERE
            PI_TGL.PESERTA_ID = PI.PESERTA_ID
            AND PI_TGL.JENIS_INDIKATOR = PI.JENIS_INDIKATOR
            AND PI_TGL.IS_VALIDATED = 1
        )
				AND jenis_input = (
          SELECT
            MAX(PI_JNS.jenis_input )
          FROM
          PESERTA_INDIKATOR_PRA PI_JNS
          WHERE
            PI_JNS.PESERTA_ID = PI.PESERTA_ID
            AND PI_JNS.JENIS_INDIKATOR = PI.JENIS_INDIKATOR
            AND PI_JNS.IS_VALIDATED = 1
        )
				AND PI.JENIS_INDIKATOR = 'tenaga_kerja'
				AND ROWNUM = 1
			) ELSE NULL
		END",
  ],

  //api ksbb aggregate
  'ksbb_aggregate' => [
    'perizinan' => '
      SELECT
        kelurahan,
        kecamatan,
        kabupaten as wilayah,
        sum(
          case when id in (SELECT DISTINCT peserta_id FROM peserta_perizinan)
          then 1 else 0 end
        ) berizin,
        sum(
          case when id not in (SELECT DISTINCT peserta_id FROM peserta_perizinan)
          then 1 else 0 end
        ) belum_berizin
      FROM
        (
        SELECT
          *
        FROM
          (
          SELECT DISTINCT
            pp.id,
          CASE
              WHEN ppu.alamat_rumah = 1 THEN
              pp.kelurahan ELSE kel.nama_kemendagri
            END AS kelurahan,
          CASE
              WHEN ppu.alamat_rumah = 1 THEN
              pp.kecamatan ELSE kec.nama_kemendagri
            END AS kecamatan,
          CASE
              WHEN ppu.alamat_rumah = 1 THEN
              pp.kabupaten ELSE kab.nama
            END AS kabupaten
          FROM
            profil_peserta pp
            INNER JOIN peserta_profil_usaha ppu ON ppu.peserta_id = pp.id
            LEFT JOIN ref_kelurahan kel ON kel.id = ppu.kelurahan_id
            LEFT JOIN ref_kecamatan kec ON kec.id = ppu.kecamatan_id
            LEFT JOIN ref_kabupaten kab ON kab.id = ppu.kabupaten_id
          ) wilayah
        ) wilayah2
      GROUP BY
        kelurahan,
        kecamatan,
        kabupaten
      ORDER BY kelurahan
    ',
    'jenis_usaha' => '
      SELECT
        wilayah.*,
        rju.id AS rju_id
      FROM
        (
        SELECT DISTINCT
          pp.id,
          CASE
            WHEN ppu.alamat_rumah = 1 THEN
            pp.kelurahan ELSE kel.nama_kemendagri
          END AS kelurahan,
          CASE
            WHEN ppu.alamat_rumah = 1 THEN
            pp.kecamatan ELSE kec.nama_kemendagri
          END AS kecamatan,
          CASE
            WHEN ppu.alamat_rumah = 1 THEN
            pp.kabupaten ELSE kab.nama
          END AS kabupaten,
          ppu.jenis_usaha
        FROM
          profil_peserta pp
          INNER JOIN peserta_profil_usaha ppu ON ppu.peserta_id = pp.id
          LEFT JOIN ref_kelurahan kel ON kel.id = ppu.kelurahan_id
          LEFT JOIN ref_kecamatan kec ON kec.id = ppu.kecamatan_id
          LEFT JOIN ref_kabupaten kab ON kab.id = ppu.kabupaten_id
        ) wilayah
        INNER JOIN ref_jenis_usaha rju ON rju.id = wilayah.jenis_usaha
    ',
    'bantuan' => '
      SELECT
        wilayah.*
      FROM
        (
        SELECT DISTINCT
          pp.id,
          bantuan_id,
          CASE
            WHEN ppu.alamat_rumah = 1 THEN
            pp.kelurahan ELSE kel.nama_kemendagri
          END AS kelurahan,
          CASE
            WHEN ppu.alamat_rumah = 1 THEN
            pp.kecamatan ELSE kec.nama_kemendagri
          END AS kecamatan,
          CASE
            WHEN ppu.alamat_rumah = 1 THEN
            pp.kabupaten ELSE kab.nama
          END AS kabupaten,
          (
            SELECT
              min(regexp_substr( ppu.bantuan_id , \'[^,]+\', 1, LEVEL ))
            FROM
              dual CONNECT BY LEVEL <= regexp_count ( ppu.bantuan_id , \',\' ) + 1
          ) as bantuan
        FROM
          profil_peserta pp
          INNER JOIN peserta_profil_usaha ppu ON ppu.peserta_id = pp.id
          LEFT JOIN ref_kelurahan kel ON kel.id = ppu.kelurahan_id
          LEFT JOIN ref_kecamatan kec ON kec.id = ppu.kecamatan_id
          LEFT JOIN ref_kabupaten kab ON kab.id = ppu.kabupaten_id
        ) wilayah
          INNER JOIN ref_general gen ON gen.id = (
            SELECT
              min(regexp_substr( wilayah.bantuan_id, \'[^,]+\', 1, LEVEL ))
            FROM
              dual CONNECT BY LEVEL <= regexp_count ( wilayah.bantuan_id, \',\' ) + 1
          )
    '
  ]
];
