FROM mysql:8.4

COPY --chmod=755 docker/db/check-data-dir.sh /usr/local/bin/check-data-dir.sh
ENTRYPOINT ["/usr/local/bin/check-data-dir.sh"]
CMD ["mysqld"]

COPY _mysql50_e-learning.sql /docker-entrypoint-initdb.d/
